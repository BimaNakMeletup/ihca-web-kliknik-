<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Schedule;
use App\Models\Booking;
use App\Models\SubService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;

class BookingController extends Controller
{
    // KONSTANTA SISTEM (Ambil dari AdminController)
    const MAX_ROLLING_MONTHS = 30;  
    const DEFAULT_MAX_CAPACITY = 4; 
    const DEFAULT_TRAINER_ID = 3;   
    
    const SESSION_TIMES = [
        ['start' => '09:00:00', 'end' => '10:30:00', 'duration_minutes' => 90],
        ['start' => '13:00:00', 'end' => '14:30:00', 'duration_minutes' => 90],
        ['start' => '16:00:00', 'end' => '17:30:00', 'duration_minutes' => 90],
    ];

    // --- HELPER LOGIC: Membuat Jadwal Harian (Jika Belum Ada) ---
    private function createDailySchedules($date, $defaultTrainerId)
    {
        $sessionTimes = self::SESSION_TIMES;

        foreach ($sessionTimes as $time) {
            $existingSchedule = Schedule::whereDate('date', $date)
                                        ->whereTime('start_time', $time['start'])
                                        ->first();
                                        
            if (!$existingSchedule) {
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
    // --- AKHIR HELPER ---


    // [user.booking.create] Menampilkan form awal
    public function create()
    {
        $services = Service::with('subServices')->get();

        return view('user.createBooking', [
            'services' => $services,
            'availableSessions' => null, 
            'selectedDate' => null,
            'selectedSubServiceId' => null,
        ]);
    }
    
    // [user.booking.find_sessions] Mencari Sesi Tersedia (Termasuk Auto-Creation)
    public function findSessions(Request $request)
    {
        $request->validate([
            'sub_service_id' => 'required|integer',
            'booking_date' => 'required|date|after_or_equal:today',
        ]);

        $bookingDate = $request->booking_date;
        $inputDate = Carbon::parse($bookingDate);
        $maxDate = Carbon::today()->addMonths(self::MAX_ROLLING_MONTHS);

        // 1. Cek Batas Maksimum 30 Bulan
        if ($inputDate->greaterThan($maxDate)) {
             return redirect()->route('user.booking.create')->with('error', 'Tanggal booking tidak tersedia. Jadwal hanya dibuka hingga '. $maxDate->format('d F Y') . '.');
        }

        // 2. Dapatkan data sesi dengan logika Rolling Schedule/Auto-Creation
        $this->createDailySchedules($bookingDate, self::DEFAULT_TRAINER_ID);

        // 3. Ambil jadwal setelah dipastikan ada
        $schedules = Schedule::whereDate('date', $bookingDate)->get();

        // 4. Hitung Kapasitas berdasarkan schedules yang sudah ada/dibuat
        $sessionsData = $schedules->map(function ($schedule) {
            $bookedCount = $schedule->bookings->count();
            $sisaKapasitas = $schedule->max_capacity - $bookedCount;
            
            $schedule->sisa_kapasitas = $sisaKapasitas;
            $schedule->is_full = $sisaKapasitas <= 0;
            $schedule->trainer = $schedule->trainer;

            return $schedule;
        })->filter(function ($schedule) {
            // Hanya tampilkan yang tersedia
            return $schedule->is_full === false; 
        });

        // 5. Tampilkan Kembali View createBooking
        return view('user.createBooking', [
            'services' => Service::with('subServices')->get(),
            'availableSessions' => $sessionsData,
            'selectedDate' => $bookingDate,
            'selectedSubServiceId' => (int)$request->sub_service_id,
        ]);
    }
    
    // [user.booking.store] Menyimpan Booking Final (Mendeteksi Paket)
    public function store(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|integer',
            'sub_service_id' => 'required|integer',
        ]);

        $subService = SubService::find($request->sub_service_id);
        
        // Deteksi Durasi Paket: Ambil angka dari kolom package_duration (e.g., '7 Hari' -> 7)
        $durationText = $subService->package_duration;
        $duration = $durationText ? (int) filter_var($durationText, FILTER_SANITIZE_NUMBER_INT) : 1; 

        if ($duration > 1) {
            // MULTI-BOOKING (Paket)
            return $this->handlePackageBooking($request, $subService, $duration);
        } else {
            // SINGLE-BOOKING (Layanan Biasa / Paket 1 Hari)
            return $this->handleSingleBooking($request, $subService);
        }
    }
    
    
    // --- METHOD UNTUK SINGLE BOOKING (TERMASUK LAYANAN 1 HARI) ---
    private function handleSingleBooking(Request $request, SubService $subService)
    {
        DB::beginTransaction();
        try {
            $schedule = Schedule::findOrFail($request->schedule_id);

            if ($schedule->bookings()->count() >= $schedule->max_capacity) {
                DB::rollBack();
                return redirect()->route('user.booking.create')->with('error', 'Sesi ini penuh.');
            }

            // BUAT SINGLE BOOKING
            Booking::create([
                'user_id' => auth()->id(), 
                'schedule_id' => $schedule->id,
                'sub_service_id' => $request->sub_service_id,
                'booking_date' => $schedule->date, 
                'status' => 'pending_payment', 
                'price_paid' => $subService->price, // <-- HARGA TOTAL PENUH (TIDAK DIBAGI)
            ]);

            DB::commit();
            return redirect()->route('user.booking.index')->with('success', 'Permintaan booking berhasil! Silakan selesaikan pembayaran.');

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->route('user.booking.create')->with('error', 'Terjadi kesalahan sistem saat memproses single booking.');
        }
    }

    // --- METHOD UNTUK MULTI-BOOKING PAKET (N HARI) ---
    private function handlePackageBooking(Request $request, SubService $subService, int $duration)
    {
        $startSchedule = Schedule::findOrFail($request->schedule_id);
        $startDate = Carbon::parse($startSchedule->date);
        $trainerId = $startSchedule->trainer_id;
        $sessionTime = Carbon::parse($startSchedule->start_time)->format('H:i');

        // HITUNG HARGA SATUAN DENGAN PEMBAGIAN
        $totalPrice = $subService->price; 
        $unitPrice = round($totalPrice / $duration, 2); 

        DB::beginTransaction();
        try {
            
            for ($i = 0; $i < $duration; $i++) {
                $currentDate = $startDate->copy()->addDays($i)->toDateString();
                
                // 1. PASTIKAN SCHEDULE FISIK ADA (Auto-Creation)
                $this->createDailySchedules($currentDate, $trainerId);
                
                // 2. Cari schedule slot yang spesifik untuk hari ke-$i
                $currentSchedule = Schedule::whereDate('date', $currentDate)
                                           ->whereTime('start_time', $sessionTime . ':00')
                                           ->firstOrFail();
                
                // 3. SAFETY CHECK: Kapasitas
                if ($currentSchedule->bookings()->count() >= $currentSchedule->max_capacity) {
                    DB::rollBack();
                    return redirect()->route('user.booking.create')->with('error', 'Gagal booking paket: Sesi untuk tanggal ' . Carbon::parse($currentDate)->format('d M Y') . ' sudah penuh.');
                }
                
                // 4. Buat Record Booking
                Booking::create([
                    'user_id' => auth()->id(), 
                    'schedule_id' => $currentSchedule->id,
                    'sub_service_id' => $request->sub_service_id,
                    'booking_date' => $currentSchedule->date, 
                    'status' => 'pending_payment', // Status waiting for payment
                    'price_paid' => $unitPrice, // <-- HARGA SATUAN DIMASUKKAN
                ]);
            }
            
            DB::commit();
            return redirect()->route('user.booking.index')->with('success', 'Paket ' . $duration . ' hari berhasil dijadwalkan! Silakan selesaikan pembayaran.');

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->route('user.booking.create')->with('error', 'Terjadi kesalahan sistem saat memproses multi-booking: ' . $e->getMessage());
        }
    }
    
    public function index()
    {
         $myBookings = Booking::where('user_id', auth()->id())
                              ->with(['subService', 'schedule.trainer'])
                              ->orderBy('booking_date', 'desc')
                              ->get();
         return view('user.myAppointments', compact('myBookings'));
    }
}