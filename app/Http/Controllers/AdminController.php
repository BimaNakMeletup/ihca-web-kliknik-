<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use App\Models\Service;
use App\Models\SubService;
use App\Models\TrainerLeave;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    const TRAINER_ROLE_ID = 3;
    const CUSTOMER_ROLE_ID = 2;
    const SCHEDULE_MAX_CAPACITY = 4;

    const SESSION_TIMES = [
        ['start' => '09:00', 'name' => '09:00 – 10:30 WIB (Pagi)', 'duration_minutes' => 90],
        ['start' => '13:00', 'name' => '13:00 – 14:30 WIB (Siang)', 'duration_minutes' => 90],
        ['start' => '16:00', 'name' => '16:00 – 17:30 WIB (Sore)', 'duration_minutes' => 90],
    ];

    private function createDailySchedules(string $date, int $defaultTrainerId): void
    {
        foreach (self::SESSION_TIMES as $time) {
            $exists = Schedule::whereDate('date', $date)
                ->whereTime('start_time', $time['start'] . ':00')
                ->exists();

            if (!$exists) {
                Schedule::create([
                    'trainer_id' => $defaultTrainerId,
                    'date' => $date,
                    'start_time' => $time['start'] . ':00',
                    'end_time' => Carbon::parse($time['start'] . ':00')->addMinutes($time['duration_minutes'])->format('H:i:s'),
                    'max_capacity' => self::SCHEDULE_MAX_CAPACITY,
                ]);
            }
        }
    }

    private function isTrainerOnApprovedLeave(int $trainerId, string $date): bool
    {
        return TrainerLeave::where('trainer_id', $trainerId)
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date)
            ->exists();
    }

    public function bookingIndex()
    {
        $requestedBookings = Booking::where('status', 'requested')
            ->with(['user', 'subService.service', 'schedule.trainer'])
            ->orderBy('booking_date', 'asc')
            ->get();

        $confirmedBookings = Booking::where('status', 'confirmed')
            ->with(['user', 'subService.service', 'schedule.trainer'])
            ->orderBy('booking_date', 'asc')
            ->get();

        $settlementBookings = Booking::whereIn('status', ['pending_payment', 'paid'])
            ->with(['user', 'subService.service', 'schedule.trainer'])
            ->orderBy('booking_date', 'desc')
            ->get();

        $pendingLeavesCount = TrainerLeave::where('status', 'pending')->count();

        $trainers = User::where('role_id', self::TRAINER_ROLE_ID)->orderBy('name')->get();
        $services = Service::with('subServices')->get();
        $customers = User::where('role_id', self::CUSTOMER_ROLE_ID)->orderBy('name')->get();
        $sessionTimes = self::SESSION_TIMES;
        $subServices = SubService::with('service')->get();

        return view('admin.bookings.index', compact(
            'requestedBookings',
            'confirmedBookings',
            'settlementBookings',
            'pendingLeavesCount',
            'trainers',
            'services',
            'customers',
            'sessionTimes',
            'subServices'
        ));
    }

    public function storeManualBooking(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:users,id',
            'sub_service_id' => 'required|exists:sub_services,id',
            'booking_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'trainer_id' => 'required|exists:users,id',
        ]);

        if ($this->isTrainerOnApprovedLeave((int) $request->trainer_id, $request->booking_date)) {
            return back()->withInput()->with('error', 'Terapis yang dipilih sedang izin pada tanggal tersebut.');
        }

        DB::beginTransaction();
        try {
            $startTime = $request->start_time . ':00';
            $this->createDailySchedules($request->booking_date, (int) $request->trainer_id);

            $schedule = Schedule::whereDate('date', $request->booking_date)
                ->whereTime('start_time', $startTime)
                ->lockForUpdate()
                ->firstOrFail();

            if ($schedule->bookings()->count() >= $schedule->max_capacity) {
                DB::rollBack();
                return back()->withInput()->with('error', 'Sesi waktu tersebut sudah penuh.');
            }

            $schedule->update(['trainer_id' => $request->trainer_id]);
            $subService = SubService::findOrFail($request->sub_service_id);

            Booking::create([
                'user_id' => $request->customer_id,
                'schedule_id' => $schedule->id,
                'sub_service_id' => $subService->id,
                'booking_date' => $request->booking_date,
                'status' => 'confirmed',
                'price_paid' => $subService->price,
            ]);

            DB::commit();
            return redirect()->route('admin.bookings.index')
                ->with('success', 'Janji temu manual berhasil dibuat dan dikonfirmasi.');
        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            return back()->with('error', 'Slot jadwal tidak ditemukan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat janji temu manual: ' . $e->getMessage());
        }
    }

    public function assignTrainerAndConfirm(Request $request, Booking $booking)
    {
        $request->validate(['trainer_id' => 'required|exists:users,id']);

        if ($booking->status !== 'requested') {
            return back()->with('error', 'Janji temu ini sudah diproses sebelumnya.');
        }

        if ($this->isTrainerOnApprovedLeave((int) $request->trainer_id, $booking->booking_date)) {
            return back()->with('error', 'Terapis tersebut sedang dalam masa izin yang disetujui pada tanggal ini.');
        }

        DB::beginTransaction();
        try {
            $booking->schedule->update(['trainer_id' => $request->trainer_id]);
            $booking->update(['status' => 'confirmed']);

            DB::commit();
            return back()->with('success', 'Janji temu dikonfirmasi dan terapis telah ditugaskan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengonfirmasi janji temu: ' . $e->getMessage());
        }
    }

    public function rejectBooking(Booking $booking)
    {
        if ($booking->status !== 'requested') {
            return back()->with('error', 'Hanya permintaan baru yang dapat ditolak.');
        }

        $booking->update(['status' => 'rejected']);
        return back()->with('success', 'Permintaan janji temu telah ditolak.');
    }

    public function completeBooking(Booking $booking)
    {
        if (!in_array($booking->status, ['pending_payment', 'paid'], true)) {
            return back()->with('error', 'Hanya sesi pasca-layanan yang dapat diverifikasi selesai.');
        }

        $booking->update(['status' => 'completed']);
        return back()->with('success', 'Pembayaran diverifikasi dan transaksi ditandai selesai.');
    }

    public function bulkReject(Request $request)
    {
        if (!$request->booking_ids) {
            return back()->with('error', 'Pilih minimal satu permintaan terlebih dahulu.');
        }

        $ids = array_filter(array_map('intval', explode(',', $request->booking_ids)));
        if (empty($ids)) {
            return back()->with('error', 'Data pilihan tidak valid.');
        }

        $updated = Booking::whereIn('id', $ids)
            ->where('status', 'requested')
            ->update(['status' => 'rejected']);

        return back()->with('success', $updated . ' permintaan janji temu telah ditolak.');
    }

    public function updateBooking(Request $request, Booking $booking)
    {
        $request->validate([
            'booking_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'trainer_id' => 'required|exists:users,id',
            'sub_service_id' => 'required|exists:sub_services,id',
            'status' => 'required|string|in:requested,confirmed,rejected,completed,cancelled,failed,pending_payment,paid',
        ]);

        if (
            in_array($request->status, ['confirmed', 'pending_payment', 'paid'], true)
            && $this->isTrainerOnApprovedLeave((int) $request->trainer_id, $request->booking_date)
        ) {
            return back()->with('error', 'Terapis tersebut sedang izin pada tanggal yang dipilih.');
        }

        DB::beginTransaction();
        try {
            $newDate = $request->booking_date;
            $newStartTime = $request->start_time . ':00';
            $newTrainerId = (int) $request->trainer_id;

            $this->createDailySchedules($newDate, $newTrainerId);

            $newSchedule = Schedule::whereDate('date', $newDate)
                ->whereTime('start_time', $newStartTime)
                ->lockForUpdate()
                ->firstOrFail();

            $existingBookingsCount = $newSchedule->bookings()
                ->where('id', '!=', $booking->id)
                ->count();

            if (
                !in_array($request->status, ['rejected', 'cancelled', 'failed'], true)
                && $existingBookingsCount >= $newSchedule->max_capacity
            ) {
                DB::rollBack();
                return back()->with('error', 'Sesi waktu tujuan sudah penuh.');
            }

            $subService = SubService::findOrFail($request->sub_service_id);

            $booking->update([
                'schedule_id' => $newSchedule->id,
                'booking_date' => $newSchedule->date,
                'sub_service_id' => $subService->id,
                'status' => $request->status,
                'price_paid' => ((int) $booking->sub_service_id !== (int) $subService->id)
                    ? $subService->price
                    : $booking->price_paid,
            ]);

            $newSchedule->update(['trainer_id' => $newTrainerId]);

            DB::commit();
            return back()->with('success', 'Data janji temu berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui janji temu: ' . $e->getMessage());
        }
    }

    public function allHistoryIndex()
    {
        $allBookings = Booking::with(['user', 'subService.service', 'schedule.trainer'])
            ->orderBy('booking_date', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $trainers = User::where('role_id', self::TRAINER_ROLE_ID)->orderBy('name')->get();
        $subServices = SubService::with('service')->get();
        $sessionTimes = self::SESSION_TIMES;

        return view('admin.history.all', compact('allBookings', 'trainers', 'subServices', 'sessionTimes'));
    }

    public function destroyBooking(Booking $booking)
    {
        $booking->delete();
        return back()->with('success', 'Data janji temu telah dihapus.');
    }

    public function trainerLeavesIndex()
    {
        $leaves = TrainerLeave::with('trainer')->orderBy('created_at', 'desc')->get();
        return view('admin.leaves.index', compact('leaves'));
    }

    public function approveLeave($id)
    {
        $leave = TrainerLeave::findOrFail($id);
        if ($leave->status !== 'pending') {
            return back()->with('error', 'Pengajuan izin ini sudah diproses.');
        }

        DB::beginTransaction();
        try {
            $leave->update(['status' => 'approved']);

            $bookings = Booking::whereBetween('booking_date', [$leave->start_date, $leave->end_date])
                ->whereHas('schedule', fn ($q) => $q->where('trainer_id', $leave->trainer_id))
                ->where('status', 'confirmed')
                ->get();

            foreach ($bookings as $booking) {
                $booking->update(['status' => 'requested']);
            }

            DB::commit();
            return back()->with('success', 'Izin disetujui. ' . $bookings->count() . ' jadwal terkonfirmasi dikembalikan ke antrean permintaan untuk penugasan ulang.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyetujui izin: ' . $e->getMessage());
        }
    }

    public function rejectLeave($id)
    {
        $leave = TrainerLeave::findOrFail($id);
        if ($leave->status !== 'pending') {
            return back()->with('error', 'Pengajuan izin ini sudah diproses.');
        }

        $leave->update(['status' => 'rejected']);
        return back()->with('success', 'Pengajuan izin terapis ditolak.');
    }
}
