<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\TrainerLeave;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrainerController extends Controller
{
    public function dashboard()
    {
        $trainerId = auth()->id();
        $today = Carbon::today()->toDateString();

        $allUpcomingSessions = Booking::where('status', 'confirmed')
            ->whereDate('booking_date', '>=', $today)
            ->whereHas('schedule', fn ($q) => $q->where('trainer_id', $trainerId))
            ->with(['user', 'subService.service', 'schedule.trainer'])
            ->orderBy('booking_date', 'asc')
            ->get();

        $todaySessions = $allUpcomingSessions->filter(fn ($b) => $b->booking_date === $today);
        $futureSessions = $allUpcomingSessions->filter(fn ($b) => $b->booking_date !== $today);

        $awaitingPaymentCount = Booking::whereIn('status', ['pending_payment', 'paid'])
            ->whereHas('schedule', fn ($q) => $q->where('trainer_id', $trainerId))
            ->count();

        $completedCount = Booking::where('status', 'completed')
            ->whereHas('schedule', fn ($q) => $q->where('trainer_id', $trainerId))
            ->count();

        return view('trainer.dashboard', compact(
            'todaySessions',
            'futureSessions',
            'awaitingPaymentCount',
            'completedCount'
        ));
    }

    public function markAsCompleted(Booking $booking)
    {
        if (!$booking->schedule || (int) $booking->schedule->trainer_id !== (int) auth()->id()) {
            abort(403);
        }

        if ($booking->status !== 'confirmed') {
            return back()->with('error', 'Hanya sesi berstatus terkonfirmasi yang dapat ditandai selesai.');
        }

        DB::beginTransaction();
        try {
            $booking->update(['status' => 'pending_payment']);
            DB::commit();

            return back()->with('success', 'Sesi ditandai selesai. Tagihan pembayaran kini terbuka untuk pelanggan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui status sesi.');
        }
    }

    public function sessions()
    {
        return redirect()->route('trainer.dashboard');
    }

    public function schedule()
    {
        $trainerId = auth()->id();
        $today = Carbon::today()->toDateString();

        $upcomingByDate = Booking::where('status', 'confirmed')
            ->whereDate('booking_date', '>=', $today)
            ->whereHas('schedule', fn ($q) => $q->where('trainer_id', $trainerId))
            ->with(['user', 'subService.service', 'schedule'])
            ->orderBy('booking_date', 'asc')
            ->get()
            ->groupBy('booking_date');

        $upcomingLeaves = TrainerLeave::where('trainer_id', $trainerId)
            ->whereDate('end_date', '>=', $today)
            ->orderBy('start_date', 'asc')
            ->get();

        return view('trainer.schedule', compact('upcomingByDate', 'upcomingLeaves'));
    }

    public function history()
    {
        $trainerId = auth()->id();
        $historySessions = Booking::whereIn('status', ['pending_payment', 'paid', 'completed', 'cancelled', 'rejected'])
            ->whereHas('schedule', fn ($q) => $q->where('trainer_id', $trainerId))
            ->with(['user', 'subService.service', 'schedule'])
            ->orderBy('booking_date', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('trainer.history', compact('historySessions'));
    }

    public function createLeaveForm()
    {
        $myLeaves = TrainerLeave::where('trainer_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('trainer.leaves.create', compact('myLeaves'));
    }

    public function storeLeave(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:1000',
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $photoPath = $request->file('photo')->store('leaves', 'public');

        TrainerLeave::create([
            'trainer_id' => auth()->id(),
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'reason' => $validated['reason'],
            'photo_path' => $photoPath,
            'status' => 'pending',
        ]);

        return redirect()->route('trainer.leaves.create')
            ->with('success', 'Pengajuan izin terkirim dan menunggu persetujuan admin.');
    }
}
