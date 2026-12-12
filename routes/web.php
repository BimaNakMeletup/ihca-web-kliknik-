<?php

use Illuminate\Support\Facades\Route;
use App\Models\Booking;
use App\Models\Schedule;
use App\Models\Service;
use Carbon\Carbon;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ScheduleController;

Route::get('/', function () {
    $services = Service::with('subServices')->get();

    $today = Carbon::today();
    $tomorrow = Carbon::tomorrow();
    $dates = [$today->toDateString(), $tomorrow->toDateString()];

    $schedules = Schedule::whereIn('date', $dates)
        ->get()
        ->keyBy(fn ($s) => $s->date . '_' . substr($s->start_time, 0, 5));

    $bookings = Booking::whereIn('booking_date', $dates)
        ->whereNotIn('status', ['rejected', 'cancelled', 'failed'])
        ->with('schedule')
        ->get()
        ->groupBy(fn ($b) => $b->booking_date . '_' . ($b->schedule ? substr($b->schedule->start_time, 0, 5) : '09:00'));

    $buildDay = function (Carbon $day) use ($schedules, $bookings) {
        $dStr = $day->toDateString();
        $slots = [];
        foreach (ScheduleController::SESSIONS as $s) {
            $key = $dStr . '_' . $s['key'];
            $sched = $schedules->get($key);
            $cap = $sched ? (int) $sched->max_capacity : ScheduleController::DEFAULT_CAPACITY;
            $used = $bookings->get($key, collect())->count();
            $rem = max(0, $cap - $used);
            $slots[] = [
                'label' => $s['label'],
                'range' => $s['range'],
                'max' => $cap,
                'used' => $used,
                'remaining' => $rem,
                'is_full' => $rem <= 0,
            ];
        }
        return [
            'date' => $dStr,
            'formatted' => $day->translatedFormat('l, d M Y'),
            'slots' => $slots,
        ];
    };

    $livePreview = [
        'today' => $buildDay($today),
        'tomorrow' => $buildDay($tomorrow),
    ];

    return view('welcome', compact('services', 'livePreview'));
})->name('home');

Route::get('/jadwal', [ScheduleController::class, 'index'])->name('schedule.index');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth'])->group(function () {

    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');

    // 1. ADMIN
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'bookingIndex'])->name('dashboard');

        Route::prefix('bookings')->name('bookings.')->group(function () {
            Route::get('/', [AdminController::class, 'bookingIndex'])->name('index');
            Route::post('/store-manual', [AdminController::class, 'storeManualBooking'])->name('store_manual');
            Route::post('/bulk-reject', [AdminController::class, 'bulkReject'])->name('bulk_reject');
            Route::post('/{booking}/assign-confirm', [AdminController::class, 'assignTrainerAndConfirm'])->name('assign.confirm');
            Route::post('/{booking}/reject', [AdminController::class, 'rejectBooking'])->name('reject');
            Route::post('/{booking}/complete', [AdminController::class, 'completeBooking'])->name('complete');
            Route::put('/{booking}', [AdminController::class, 'updateBooking'])->name('update');
            Route::delete('/{booking}', [AdminController::class, 'destroyBooking'])->name('destroy');
        });

        Route::get('/all-history', [AdminController::class, 'allHistoryIndex'])->name('history.all');
        Route::get('/trainer-leaves', [AdminController::class, 'trainerLeavesIndex'])->name('leaves.index');
        Route::post('/trainer-leaves/{leave}/approve', [AdminController::class, 'approveLeave'])->name('leaves.approve');
        Route::post('/trainer-leaves/{leave}/reject', [AdminController::class, 'rejectLeave'])->name('leaves.reject');
    });

    // 2. TRAINER
    Route::middleware(['role:trainer'])->prefix('trainer')->name('trainer.')->group(function () {
        Route::get('/dashboard', [TrainerController::class, 'dashboard'])->name('dashboard');
        Route::get('/schedule', [TrainerController::class, 'schedule'])->name('schedule');
        Route::get('/sessions', [TrainerController::class, 'sessions'])->name('sessions');
        Route::get('/history', [TrainerController::class, 'history'])->name('history');
        Route::post('/sessions/{booking}/complete', [TrainerController::class, 'markAsCompleted'])->name('sessions.complete');
        Route::get('/leaves/create', [TrainerController::class, 'createLeaveForm'])->name('leaves.create');
        Route::post('/leaves/store', [TrainerController::class, 'storeLeave'])->name('leaves.store');
    });

    // 3. PELANGGAN
    Route::middleware(['role:user'])->prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
        Route::get('/appointments', [UserController::class, 'listAppointments'])->name('appointments');
        Route::get('/history', [UserController::class, 'history'])->name('history');
        Route::post('/pay/{booking}', [UserController::class, 'payBooking'])->name('pay');
        Route::patch('/cancel/{booking}', [UserController::class, 'cancelBooking'])->name('cancel');

        Route::prefix('booking')->name('booking.')->group(function () {
            Route::get('/', [BookingController::class, 'index'])->name('index');
            Route::get('/create', [BookingController::class, 'create'])->name('create');
            Route::post('/sessions', [BookingController::class, 'findSessions'])->name('find_sessions');
            Route::post('/', [BookingController::class, 'store'])->name('store');
        });
    });
});
