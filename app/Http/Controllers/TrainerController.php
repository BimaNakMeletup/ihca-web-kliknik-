<?php

namespace App\Http\Controllers;

use App\Models\Booking; 
use App\Models\User;
use App\Models\Schedule; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; // Pastikan Carbon di-import

class TrainerController extends Controller
{
    // ID role Trainer (Ganti jika role ID Anda berbeda dari 3)
    const TRAINER_ROLE_ID = 3; 

    /**
     * Menampilkan halaman dashboard Trainer dengan tugas hari ini.
     * Metode ini dipanggil oleh route('trainer.dashboard').
     */
public function dashboard()
{
    $trainerId = auth()->id();
    $today = Carbon::today()->toDateString();

    // 1. Ambil SEMUA sesi yang akan datang (dari hari ini dan seterusnya)
    $allUpcomingSessions = \App\Models\Booking::whereIn('status', ['confirmed', 'paid']) 
        ->whereDate('booking_date', '>=', $today)
        ->whereHas('schedule', fn($q) => $q->where('trainer_id', $trainerId))
        ->with('user', 'subService', 'schedule.trainer')
        ->orderBy('booking_date', 'asc')
        ->get();

    // 2. Bagi koleksi menjadi DUA kelompok: Hari Ini dan Akan Datang
    $todaySessions = $allUpcomingSessions->filter(fn($b) => $b->booking_date === $today);
    $futureSessions = $allUpcomingSessions->filter(fn($b) => $b->booking_date !== $today);
        
    // Variabel yang dikirim: $todaySessions dan $futureSessions
    return view('trainer.dashboard', compact('todaySessions', 'futureSessions'));
}
    
    /**
     * Trainer menandai sesi yang telah selesai dilaksanakan, mengubah status menjadi 
     * pending_payment untuk audit keuangan (Sesuai permintaan user).
     * Metode ini dipanggil oleh route('trainer.sessions.complete').
     */
    public function markAsCompleted(Booking $booking)
    {
        // Hanya izinkan jika statusnya CONFIRMED atau PAID
        if ($booking->status === 'confirmed' || $booking->status === 'paid') {
            
            DB::beginTransaction();
            try {
                // Ubah status ke pending_payment (Audit Keuangan Pasca-Layanan)
                $booking->status = 'pending_payment'; 
                $booking->save();
                
                DB::commit();
                return back()->with('success', 'Sesi berhasil ditandai selesai. Status kini "Menunggu Pembayaran/Audit".');
                
            } catch (\Exception $e) {
                DB::rollBack();
                return back()->with('error', 'Gagal menyelesaikan sesi.');
            }
        }
        return back()->with('error', 'Sesi hanya bisa diselesaikan jika berstatus Confirmed atau Paid.');
    }

    // --- METODE LAINNYA (Sesuai Struktur Sidebar dan Routing) ---
    
    // Metode ini hanya placeholder, biasanya memuat view sessions yang sama dengan dashboard
    public function sessions()
    {
        return $this->dashboard(); // Menggunakan logic dashboard untuk menampilkan sesi hari ini
    }
    
    public function schedule()
    {
        // Placeholder untuk kalender/jadwal mingguan trainer
        return view('trainer.schedule');
    }

    public function history()
    {
        // Menampilkan riwayat sesi trainer yang sudah completed/cancelled
        $trainerId = auth()->id();
        $historySessions = Booking::whereIn('status', ['completed', 'cancelled', 'rejected'])
            ->whereHas('schedule', fn($q) => $q->where('trainer_id', $trainerId))
            ->with('user', 'subService', 'schedule.trainer')
            ->orderBy('booking_date', 'desc')
            ->get();
            
        return view('trainer.history', compact('historySessions'));
    }
}