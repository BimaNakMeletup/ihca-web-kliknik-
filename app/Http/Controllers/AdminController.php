<?php

namespace App\Http\Controllers;

use App\Models\Booking; 
use App\Models\User; 
use App\Models\Schedule;
use App\Models\Service; 
use App\Models\SubService; // DITAMBAHKAN UNTUK EDIT LAYANAN
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AdminController extends Controller
{
    // KONSTANTA SISTEM
    const TRAINER_ROLE_ID = 3; 
    const CUSTOMER_ROLE_ID = 2; // GANTI JIKA BERBEDA
    const SCHEDULE_MAX_CAPACITY = 4;
    
    // Definisikan Sesi Waktu
    const SESSION_TIMES = [
        ['start' => '09:00', 'name' => '09:00 WIB (Pagi)', 'duration_minutes' => 90],
        ['start' => '13:00', 'name' => '13:00 WIB (Siang)', 'duration_minutes' => 90],
        ['start' => '16:00', 'name' => '16:00 WIB (Sore)', 'duration_minutes' => 90],
    ];

    // --- METODE HELPER: Membuat Jadwal Harian (Jika Belum Ada) ---
    private function createDailySchedules($date, $defaultTrainerId)
    {
        $sessionTimes = self::SESSION_TIMES;

        foreach ($sessionTimes as $time) {
            $existingSchedule = Schedule::whereDate('date', $date)
                                        ->whereTime('start_time', $time['start'] . ':00')
                                        ->first();
                                        
            if (!$existingSchedule) {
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

    // --- METODE BOOKING ADMIN (CRUD) ---

    public function dashboard()
    {
        return view('admin.dashboard');
    }
    
    /**
     * [READ] Menampilkan semua daftar booking dan data untuk form manual.
     */
    public function bookingIndex()
    {
        $requestedBookings = Booking::where('status', 'requested')->with('user', 'subService', 'schedule.trainer')->orderBy('booking_date', 'asc')->get();
        $confirmedBookings = Booking::where('status', 'confirmed')->with('user', 'subService', 'schedule.trainer')->orderBy('booking_date', 'asc')->get();

        // Data untuk Form Manual & Aksi
        $trainers = User::where('role_id', self::TRAINER_ROLE_ID)->get(); 
        $services = Service::with('subServices')->get();
        $customers = User::where('role_id', self::CUSTOMER_ROLE_ID)->get(); 
        $sessionTimes = self::SESSION_TIMES;
            
        return view('admin.bookings.index', [
            'requestedBookings' => $requestedBookings,
            'confirmedBookings' => $confirmedBookings,
            'trainers' => $trainers,
            'services' => $services, 
            'customers' => $customers, 
            'sessionTimes' => $sessionTimes, 
            'subServices' => SubService::with('service')->get(), // Untuk Dropdown Edit Modal
        ]);
    }
    
    /**
     * [CREATE] Memproses penyimpanan booking manual dari Admin.
     */
    public function storeManualBooking(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:users,id',
            'sub_service_id' => 'required|exists:sub_services,id',
            'booking_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'trainer_id' => 'required|exists:users,id',
        ]);

        DB::beginTransaction();
        try {
            $startTime = $request->start_time . ':00'; 
            
            // 1. Ciptakan jadwal harian jika belum ada
            $this->createDailySchedules($request->booking_date, $request->trainer_id); 
            
            // 2. Cari schedule slot yang spesifik
            $schedule = Schedule::whereDate('date', $request->booking_date)
                                ->whereTime('start_time', $startTime)
                                ->firstOrFail(); 
            
            // 3. Cek kapasitas
            if ($schedule->bookings()->count() >= $schedule->max_capacity) {
                DB::rollBack();
                return back()->with('error', 'Sesi yang dipilih sudah penuh (kapasitas habis).');
            }
            
            // 4. Update trainer (pastikan trainer yang dipilih admin tercatat di schedule)
            $schedule->trainer_id = $request->trainer_id;
            $schedule->save();

            // 5. Buat Record Booking
            Booking::create([
                'user_id' => $request->customer_id, 
                'schedule_id' => $schedule->id,
                'sub_service_id' => $request->sub_service_id,
                'booking_date' => $request->booking_date, 
                'status' => 'confirmed', 
            ]);

            DB::commit();

            return redirect()->route('admin.bookings.index')
                            ->with('success', 'Booking manual berhasil dibuat dan dikonfirmasi.');

        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat booking: Slot jadwal tidak ditemukan setelah pembuatan otomatis.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat booking manual: ' . $e->getMessage());
        }
    }

    /**
     * [UPDATE] Menetapkan Trainer untuk Schedule dan Mengkonfirmasi Booking.
     */
    public function assignTrainerAndConfirm(Request $request, Booking $booking)
    {
        $request->validate(['trainer_id' => 'required|exists:users,id']);

        DB::beginTransaction();
        try {
            if ($booking->status !== 'requested') {
                DB::rollBack();
                return back()->with('error', 'Booking sudah tidak dalam status requested.');
            }
            
            $schedule = $booking->schedule;
            $schedule->trainer_id = $request->trainer_id;
            $schedule->save();
            
            $booking->status = 'confirmed';
            $booking->save();
            
            DB::commit();

            return back()->with('success', 'Booking berhasil dikonfirmasi dan Trainer ditugaskan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'KONFIRMASI GAGAL: Terjadi kesalahan saat menyimpan data. Error: ' . $e->getMessage());
        }
    }
    
    /**
     * [UPDATE] Menolak Permintaan Booking
     */
    public function rejectBooking(Booking $booking)
    {
        if ($booking->status === 'requested') {
            $booking->status = 'rejected';
            $booking->save();

            return back()->with('success', 'Booking berhasil ditolak dan slot dikembalikan.');
        }
        return back()->with('error', 'Booking tidak dapat ditolak.');
    }

    /**
     * [UPDATE] Memproses update data schedule (menggunakan Tanggal & Waktu baru).
     */
    public function updateBooking(Request $request, Booking $booking)
    {
        $request->validate([
            'new_date' => 'required|date',
            'new_start_time' => 'required|date_format:H:i',
            'new_trainer_id' => 'required|exists:users,id',
            'sub_service_id' => 'required|exists:sub_services,id',
            'new_status' => 'required|string|in:requested,confirmed,rejected,completed,cancelled,failed,pending_payment,paid', // <-- BARU: Validasi Status
        ]);

        DB::beginTransaction();
        try {
            $newStartTime = $request->new_start_time . ':00'; 
            
            // 1. Ciptakan jadwal harian jika belum ada
            $this->createDailySchedules($request->new_date, $request->new_trainer_id);
            
            // 2. Cari schedule slot yang spesifik
            $newSchedule = Schedule::whereDate('date', $request->new_date)
                                ->whereTime('start_time', $newStartTime)
                                ->firstOrFail(); 

            // 3. SAFETY CHECK: Pastikan slot baru belum penuh
            $existingBookingsCount = $newSchedule->bookings()->where('id', '!=', $booking->id)->count();

            if ($existingBookingsCount >= $newSchedule->max_capacity) {
                DB::rollBack();
                return back()->with('error', 'Sesi yang dipilih sudah penuh. Silakan pilih sesi lain.');
            }

            // 4. Update Booking record
            $booking->schedule_id = $newSchedule->id;
            $booking->booking_date = $newSchedule->date; 
            $booking->sub_service_id = $request->sub_service_id; 
            
            // 5. BARU: Update Status
            $booking->status = $request->new_status; 
            
            $booking->save();
            
            // 6. Update Trainer pada Schedule yang BARU
            $newSchedule->trainer_id = $request->new_trainer_id;
            $newSchedule->save();

            DB::commit();

            return redirect()->route('admin.bookings.index')
                            ->with('success', 'Booking berhasil diperbarui (termasuk Status & Jadwal).');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui booking: ' . $e->getMessage());
        }
    }

public function allHistoryIndex()
{
    // Mengambil SEMUA booking, mengurutkan dari yang terbaru
    $allBookings = \App\Models\Booking::with('user', 'subService', 'schedule.trainer')
        ->orderBy('booking_date', 'desc')
        ->orderBy('created_at', 'desc')
        ->get();
        
    // Pastikan Anda membuat folder views/admin/history/ dan file all.blade.php
    return view('admin.history.all', compact('allBookings'));
}

    /**
     * [DELETE] Menghapus record booking secara paksa.
     */
    public function destroyBooking(Booking $booking)
    {
        $booking->delete();
        
        return back()->with('success', 'Booking berhasil dihapus secara permanen.');
    }
    
    // --- METODE ADMIN LAINNYA ---
    public function usersIndex() { return view('admin.users.index'); }
    public function trainersIndex() { return view('admin.trainers.index'); }
    public function servicesIndex() { return view('admin.services.index'); }
    public function reportsIndex() { return view('admin.reports.index'); }
}