<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use App\Models\Service;
use App\Models\SubService;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    const MAX_ROLLING_MONTHS = 30;
    const DEFAULT_MAX_CAPACITY = 4;
    const TRAINER_ROLE_ID = 3;

    const SESSION_TIMES = [
        ['start' => '09:00:00', 'end' => '10:30:00', 'label' => 'Pagi'],
        ['start' => '13:00:00', 'end' => '14:30:00', 'label' => 'Siang'],
        ['start' => '16:00:00', 'end' => '17:30:00', 'label' => 'Sore'],
    ];

    private function defaultTrainerId(): int
    {
        return (int) (User::where('role_id', self::TRAINER_ROLE_ID)->value('id') ?? 3);
    }

    private function createDailySchedules(string $date, int $defaultTrainerId): void
    {
        foreach (self::SESSION_TIMES as $time) {
            $exists = Schedule::whereDate('date', $date)
                ->whereTime('start_time', $time['start'])
                ->exists();

            if (!$exists) {
                Schedule::create([
                    'trainer_id' => $defaultTrainerId,
                    'date' => $date,
                    'start_time' => $time['start'],
                    'end_time' => $time['end'],
                    'max_capacity' => self::DEFAULT_MAX_CAPACITY,
                ]);
            }
        }
    }

    public function create(Request $request)
    {
        $services = Service::with('subServices')->get();
        $preselectedId = $request->query('sub_service_id') ? (int) $request->query('sub_service_id') : null;
        $preselectedDate = null;

        if ($request->filled('date')) {
            try {
                $parsed = Carbon::createFromFormat('Y-m-d', (string) $request->query('date'))->startOfDay();
                if ($parsed->greaterThanOrEqualTo(Carbon::today())) {
                    $preselectedDate = $parsed->toDateString();
                }
            } catch (Exception $e) {
                $preselectedDate = null;
            }
        }

        return view('user.createBooking', [
            'services' => $services,
            'availableSessions' => null,
            'selectedDate' => $preselectedDate,
            'selectedSubServiceId' => $preselectedId,
        ]);
    }

    public function findSessions(Request $request)
    {
        $request->validate([
            'sub_service_id' => 'required|exists:sub_services,id',
            'booking_date' => 'required|date|after_or_equal:today',
        ]);

        $bookingDate = $request->booking_date;
        $inputDate = Carbon::parse($bookingDate);
        $maxDate = Carbon::today()->addMonths(self::MAX_ROLLING_MONTHS);

        if ($inputDate->greaterThan($maxDate)) {
            return redirect()->route('user.booking.create')
                ->with('error', 'Jadwal hanya dibuka hingga ' . $maxDate->translatedFormat('d F Y') . '.');
        }

        $this->createDailySchedules($bookingDate, $this->defaultTrainerId());

        $schedules = Schedule::whereDate('date', $bookingDate)
            ->orderBy('start_time', 'asc')
            ->get();

        $sessionsData = $schedules->map(function ($schedule) {
            $bookedCount = $schedule->bookings()->count();
            $sisaKapasitas = max(0, $schedule->max_capacity - $bookedCount);

            $schedule->sisa_kapasitas = $sisaKapasitas;
            $schedule->is_full = $sisaKapasitas <= 0;

            return $schedule;
        })->filter(fn ($schedule) => !$schedule->is_full);

        return view('user.createBooking', [
            'services' => Service::with('subServices')->get(),
            'availableSessions' => $sessionsData,
            'selectedDate' => $bookingDate,
            'selectedSubServiceId' => (int) $request->sub_service_id,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'sub_service_id' => 'required|exists:sub_services,id',
        ]);

        $subService = SubService::findOrFail($request->sub_service_id);
        $durationText = $subService->package_duration;
        $duration = $durationText ? max(1, (int) filter_var($durationText, FILTER_SANITIZE_NUMBER_INT)) : 1;

        if ($duration > 1) {
            return $this->handlePackageBooking($request, $subService, $duration);
        }

        return $this->handleSingleBooking($request, $subService);
    }

    private function handleSingleBooking(Request $request, SubService $subService)
    {
        DB::beginTransaction();
        try {
            $schedule = Schedule::lockForUpdate()->findOrFail($request->schedule_id);

            if ($schedule->bookings()->count() >= $schedule->max_capacity) {
                DB::rollBack();
                return redirect()->route('user.booking.create')->with('error', 'Slot waktu ini baru saja penuh. Silakan pilih sesi lain.');
            }

            Booking::create([
                'user_id' => auth()->id(),
                'schedule_id' => $schedule->id,
                'sub_service_id' => $subService->id,
                'booking_date' => $schedule->date,
                'status' => 'requested',
                'price_paid' => $subService->price,
            ]);

            DB::commit();
            return redirect()->route('user.booking.index')
                ->with('success', 'Permintaan janji temu terkirim. Klinik akan mengonfirmasi jadwal dan terapis Anda.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->route('user.booking.create')
                ->with('error', 'Gagal memproses janji temu. Silakan coba kembali.');
        }
    }

    private function handlePackageBooking(Request $request, SubService $subService, int $duration)
    {
        $startSchedule = Schedule::findOrFail($request->schedule_id);
        $startDate = Carbon::parse($startSchedule->date);
        $trainerId = $startSchedule->trainer_id ?: $this->defaultTrainerId();
        $sessionTime = Carbon::parse($startSchedule->start_time)->format('H:i');
        $unitPrice = round($subService->price / $duration, 2);

        DB::beginTransaction();
        try {
            for ($i = 0; $i < $duration; $i++) {
                $currentDate = $startDate->copy()->addDays($i)->toDateString();
                $this->createDailySchedules($currentDate, $trainerId);

                $currentSchedule = Schedule::whereDate('date', $currentDate)
                    ->whereTime('start_time', $sessionTime . ':00')
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($currentSchedule->bookings()->count() >= $currentSchedule->max_capacity) {
                    DB::rollBack();
                    return redirect()->route('user.booking.create')
                        ->with('error', 'Paket tidak dapat dijadwalkan karena sesi tanggal ' . Carbon::parse($currentDate)->translatedFormat('d M Y') . ' sudah penuh.');
                }

                Booking::create([
                    'user_id' => auth()->id(),
                    'schedule_id' => $currentSchedule->id,
                    'sub_service_id' => $subService->id,
                    'booking_date' => $currentSchedule->date,
                    'status' => 'requested',
                    'price_paid' => $unitPrice,
                ]);
            }

            DB::commit();
            return redirect()->route('user.booking.index')
                ->with('success', 'Paket perawatan ' . $duration . ' hari berhasil diajukan dan menunggu konfirmasi admin.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->route('user.booking.create')
                ->with('error', 'Gagal memproses paket perawatan: ' . $e->getMessage());
        }
    }

    public function index()
    {
        $myBookings = Booking::where('user_id', auth()->id())
            ->with(['subService.service', 'schedule.trainer'])
            ->orderBy('booking_date', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('user.myAppointments', compact('myBookings'));
    }
}
