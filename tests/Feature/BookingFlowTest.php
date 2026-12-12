<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Role;
use App\Models\Schedule;
use App\Models\Service;
use App\Models\SubService;
use App\Models\TrainerLeave;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    private User $admin;
    private User $customer;
    private User $trainerA;
    private User $trainerB;
    private SubService $subService;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('role_name');
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('role_id');
            $table->string('name', 100);
            $table->string('email', 100)->unique();
            $table->string('password', 1000);
            $table->string('phone', 20)->nullable();
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('sub_services', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_id');
            $table->string('name');
            $table->decimal('price', 10, 2);
            $table->string('age_range')->nullable();
            $table->string('package_duration')->nullable();
            $table->timestamps();
        });

        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trainer_id');
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('max_capacity')->default(4);
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('schedule_id');
            $table->unsignedBigInteger('sub_service_id');
            $table->date('booking_date');
            $table->string('status')->default('requested');
            $table->decimal('price_paid', 10, 2)->nullable();
            $table->timestamps();
        });

        Schema::create('trainer_leaves', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trainer_id');
            $table->date('start_date');
            $table->date('end_date');
            $table->text('reason');
            $table->string('photo_path');
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        Role::insert([
            ['id' => 1, 'role_name' => 'admin'],
            ['id' => 2, 'role_name' => 'user'],
            ['id' => 3, 'role_name' => 'trainer'],
        ]);

        $this->admin = User::create([
            'name' => 'Admin Klinik',
            'email' => 'admin@clinic.test',
            'password' => Hash::make('password123'),
            'role_id' => 1,
            'phone' => '0811000001',
        ]);

        $this->customer = User::create([
            'name' => 'Ibu Nadia',
            'email' => 'nadia@clinic.test',
            'password' => Hash::make('password123'),
            'role_id' => 2,
            'phone' => '0811000002',
        ]);

        $this->trainerA = User::create([
            'name' => 'Rina',
            'email' => 'rina@clinic.test',
            'password' => Hash::make('password123'),
            'role_id' => 3,
            'phone' => '0811000003',
        ]);

        $this->trainerB = User::create([
            'name' => 'Ana',
            'email' => 'ana@clinic.test',
            'password' => Hash::make('password123'),
            'role_id' => 3,
            'phone' => '0811000004',
        ]);

        $service = Service::create(['name' => 'Treatment Baby']);
        $this->subService = SubService::create([
            'service_id' => $service->id,
            'name' => 'Baby Massage',
            'price' => 65000,
            'age_range' => '0–12 bulan',
        ]);
    }

    public function test_full_booking_to_post_session_payment_and_completion_flow(): void
    {
        $date = now()->addDay()->toDateString();

        // 1. Customer finds sessions & creates booking
        $this->actingAs($this->customer)
            ->post(route('user.booking.find_sessions'), [
                'sub_service_id' => $this->subService->id,
                'booking_date' => $date,
            ])
            ->assertOk();

        $schedule = Schedule::whereDate('date', $date)->firstOrFail();

        $this->actingAs($this->customer)
            ->post(route('user.booking.store'), [
                'schedule_id' => $schedule->id,
                'sub_service_id' => $this->subService->id,
            ])
            ->assertRedirect(route('user.booking.index'));

        $booking = Booking::firstOrFail();
        $this->assertSame('requested', $booking->status);

        // 2. Admin confirms & assigns trainerA
        $this->actingAs($this->admin)
            ->post(route('admin.bookings.assign.confirm', $booking), [
                'trainer_id' => $this->trainerA->id,
            ])
            ->assertRedirect();

        $this->assertSame('confirmed', $booking->fresh()->status);

        // 3. TrainerB cannot complete trainerA's session (403)
        $this->actingAs($this->trainerB)
            ->post(route('trainer.sessions.complete', $booking))
            ->assertForbidden();

        // 4. TrainerA completes session -> pending_payment
        $this->actingAs($this->trainerA)
            ->post(route('trainer.sessions.complete', $booking))
            ->assertRedirect();

        $this->assertSame('pending_payment', $booking->fresh()->status);

        // 5. Customer pays post-session bill -> paid
        $this->actingAs($this->customer)
            ->post(route('user.pay', $booking))
            ->assertRedirect();

        $this->assertSame('paid', $booking->fresh()->status);

        // 6. Paid session does NOT reappear as active task on trainer dashboard
        $this->actingAs($this->trainerA)
            ->get(route('trainer.dashboard'))
            ->assertOk();
        $this->assertSame(0, Booking::where('status', 'confirmed')->count());

        // 7. Admin verifies completion -> completed
        $this->actingAs($this->admin)
            ->post(route('admin.bookings.complete', $booking))
            ->assertRedirect();

        $this->assertSame('completed', $booking->fresh()->status);
    }

    public function test_bulk_reject_updates_status_without_deleting_records(): void
    {
        $schedule = Schedule::create([
            'trainer_id' => $this->trainerA->id,
            'date' => now()->addDays(2)->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '10:30:00',
            'max_capacity' => 4,
        ]);

        $b1 = Booking::create([
            'user_id' => $this->customer->id,
            'schedule_id' => $schedule->id,
            'sub_service_id' => $this->subService->id,
            'booking_date' => $schedule->date,
            'status' => 'requested',
            'price_paid' => 65000,
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.bookings.bulk_reject'), [
                'booking_ids' => (string) $b1->id,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'id' => $b1->id,
            'status' => 'rejected',
        ]);
    }

    public function test_trainer_leave_submission_approval_and_assignment_guard(): void
    {
        Storage::fake('public');
        $leaveDate = now()->addDays(3)->toDateString();

        $this->actingAs($this->trainerA)
            ->post(route('trainer.leaves.store'), [
                'start_date' => $leaveDate,
                'end_date' => $leaveDate,
                'reason' => 'Kontrol kesehatan',
                'photo' => UploadedFile::fake()->create('surat.jpg', 100, 'image/jpeg'),
            ])
            ->assertRedirect(route('trainer.leaves.create'));

        $leave = TrainerLeave::firstOrFail();
        $this->assertSame('pending', $leave->status);

        // Admin approves leave
        $this->actingAs($this->admin)
            ->post(route('admin.leaves.approve', $leave->id))
            ->assertRedirect();

        $this->assertSame('approved', $leave->fresh()->status);

        // Admin cannot assign trainerA on leaveDate
        $schedule = Schedule::create([
            'trainer_id' => $this->trainerB->id,
            'date' => $leaveDate,
            'start_time' => '09:00:00',
            'end_time' => '10:30:00',
            'max_capacity' => 4,
        ]);

        $booking = Booking::create([
            'user_id' => $this->customer->id,
            'schedule_id' => $schedule->id,
            'sub_service_id' => $this->subService->id,
            'booking_date' => $leaveDate,
            'status' => 'requested',
            'price_paid' => 65000,
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.bookings.assign.confirm', $booking), [
                'trainer_id' => $this->trainerA->id,
            ])
            ->assertSessionHas('error');

        $this->assertSame('requested', $booking->fresh()->status);
    }

    public function test_profile_email_update_works_without_email_verified_at_column(): void
    {
        $this->actingAs($this->customer)
            ->patch(route('profile.update'), [
                'name' => 'Ibu Nadia Putri',
                'email' => 'nadia.baru@clinic.test',
                'phone' => '081299998888',
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertDatabaseHas('users', [
            'id' => $this->customer->id,
            'email' => 'nadia.baru@clinic.test',
            'phone' => '081299998888',
        ]);
    }

    public function test_schedule_board_respects_role_privacy_and_does_not_mutate_db(): void
    {
        $date = now()->addDay()->toDateString();
        $schedule = Schedule::create([
            'trainer_id' => $this->trainerA->id,
            'date' => $date,
            'start_time' => '09:00:00',
            'end_time' => '10:30:00',
            'max_capacity' => 4,
        ]);

        Booking::create([
            'user_id' => $this->customer->id,
            'schedule_id' => $schedule->id,
            'sub_service_id' => $this->subService->id,
            'booking_date' => $date,
            'status' => 'confirmed',
            'price_paid' => 65000,
        ]);

        $scheduleCountBefore = Schedule::count();

        // Guest sees quota (3/4) but never patient name
        $this->get(route('schedule.index', ['start' => $date]))
            ->assertOk()
            ->assertSee('3/4 kuota')
            ->assertDontSee('Ibu Nadia');

        // Admin sees patient name & assigned trainer
        $this->actingAs($this->admin)
            ->get(route('schedule.index', ['start' => $date]))
            ->assertOk()
            ->assertSee('1/4 terisi')
            ->assertSee('Ibu Nadia')
            ->assertSee('Rina');

        $this->assertSame($scheduleCountBefore, Schedule::count());
    }
}
