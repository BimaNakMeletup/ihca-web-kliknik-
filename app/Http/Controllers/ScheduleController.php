<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use App\Models\TrainerLeave;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    const DEFAULT_CAPACITY = 4;

    const SESSIONS = [
        ['key' => '09:00', 'label' => 'Sesi Pagi', 'range' => '09:00 – 10:30 WIB'],
        ['key' => '13:00', 'label' => 'Sesi Siang', 'range' => '13:00 – 14:30 WIB'],
        ['key' => '16:00', 'label' => 'Sesi Sore', 'range' => '16:00 – 17:30 WIB'],
    ];

    public function index(Request $request)
    {
        $today = Carbon::today();
        $minBound = $today->copy()->subMonths(12);
        $maxBound = $today->copy()->addMonths(BookingController::MAX_ROLLING_MONTHS);

        $startDate = $today->copy();
        if ($request->filled('start')) {
            try {
                $parsed = Carbon::createFromFormat('Y-m-d', (string) $request->query('start'))->startOfDay();
                if ($parsed->betweenIncluded($minBound, $maxBound)) {
                    $startDate = $parsed;
                }
            } catch (\Exception $e) {
                $startDate = $today->copy();
            }
        }

        $endDate = $startDate->copy()->addDays(6);
        $startStr = $startDate->toDateString();
        $endStr = $endDate->toDateString();

        $user = Auth::user();
        $roleName = $user?->role?->role_name;

        $schedules = Schedule::whereBetween('date', [$startStr, $endStr])
            ->with('trainer')
            ->get()
            ->keyBy(fn ($s) => $s->date . '_' . substr($s->start_time, 0, 5));

        $bookingsBySlot = Booking::whereBetween('booking_date', [$startStr, $endStr])
            ->whereNotIn('status', ['rejected', 'cancelled', 'failed'])
            ->with(['user', 'subService', 'schedule.trainer'])
            ->orderBy('id', 'asc')
            ->get()
            ->groupBy(function ($b) {
                $timeKey = $b->schedule ? substr($b->schedule->start_time, 0, 5) : '09:00';
                return $b->booking_date . '_' . $timeKey;
            });

        $leaves = collect();
        if (in_array($roleName, ['admin', 'trainer'], true)) {
            $leavesQuery = TrainerLeave::with('trainer')
                ->whereIn('status', ['approved', 'pending'])
                ->whereDate('start_date', '<=', $endStr)
                ->whereDate('end_date', '>=', $startStr);

            if ($roleName === 'trainer') {
                $leavesQuery->where('trainer_id', $user->id);
            }

            $leaves = $leavesQuery->get();
        }

        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $current = $startDate->copy()->addDays($i);
            $dateStr = $current->toDateString();
            $isPast = $current->lt($today);

            $dayLeaves = $leaves->filter(
                fn ($l) => $l->start_date <= $dateStr && $l->end_date >= $dateStr
            )->values();

            $slots = [];
            foreach (self::SESSIONS as $session) {
                $lookupKey = $dateStr . '_' . $session['key'];
                $schedule = $schedules->get($lookupKey);
                $slotBookings = $bookingsBySlot->get($lookupKey, collect());

                $maxCapacity = $schedule ? (int) $schedule->max_capacity : self::DEFAULT_CAPACITY;
                $bookedCount = $slotBookings->count();
                $remaining = max(0, $maxCapacity - $bookedCount);
                $isFull = $remaining <= 0;

                $hasConfirmedOrHandled = $slotBookings->contains(
                    fn ($b) => in_array($b->status, ['confirmed', 'pending_payment', 'paid', 'completed'], true)
                );

                $slots[] = [
                    'key' => $session['key'],
                    'label' => $session['label'],
                    'range' => $session['range'],
                    'max_capacity' => $maxCapacity,
                    'booked_count' => $bookedCount,
                    'remaining' => $remaining,
                    'is_full' => $isFull,
                    'can_book' => !$isPast && !$isFull,
                    'trainer_name' => $hasConfirmedOrHandled ? ($schedule?->trainer?->name) : null,
                    'is_my_trainer_slot' => $roleName === 'trainer' && $schedule && (int) $schedule->trainer_id === (int) $user->id && $hasConfirmedOrHandled,
                    'has_my_booking' => $roleName === 'user' && $slotBookings->contains(fn ($b) => (int) $b->user_id === (int) $user->id),
                    'bookings' => $roleName === 'admin'
                        ? $slotBookings
                        : ($roleName === 'trainer'
                            ? $slotBookings->filter(fn ($b) => $schedule && (int) $schedule->trainer_id === (int) $user->id && $b->status !== 'requested')->values()
                            : collect()),
                ];
            }

            $days[] = [
                'date' => $dateStr,
                'carbon' => $current,
                'is_today' => $current->isSameDay($today),
                'is_past' => $isPast,
                'leaves' => $dayLeaves,
                'slots' => $slots,
            ];
        }

        return view('schedule.index', [
            'days' => $days,
            'sessions' => self::SESSIONS,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'prevStart' => $startDate->copy()->subDays(7)->toDateString(),
            'nextStart' => $startDate->copy()->addDays(7)->toDateString(),
            'todayStr' => $today->toDateString(),
            'roleName' => $roleName,
        ]);
    }
}
