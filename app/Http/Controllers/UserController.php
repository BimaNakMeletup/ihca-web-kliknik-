<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;

class UserController extends Controller
{
    public function dashboard()
    {
        $services = Service::with('subServices')->get();
        $activeBookings = Booking::where('user_id', auth()->id())
            ->whereIn('status', ['requested', 'confirmed', 'pending_payment', 'paid'])
            ->with(['subService.service', 'schedule.trainer'])
            ->orderBy('booking_date', 'asc')
            ->get();

        return view('user.dashboard', compact('services', 'activeBookings'));
    }

    public function listAppointments()
    {
        return redirect()->route('user.booking.index');
    }

    public function history()
    {
        return redirect()->route('user.booking.index');
    }

    public function payBooking(Booking $booking)
    {
        if ((int) $booking->user_id !== (int) auth()->id()) {
            abort(403);
        }

        if ($booking->status !== 'pending_payment') {
            return back()->with('error', 'Pembayaran hanya tersedia setelah sesi selesai dilaksanakan.');
        }

        $booking->update(['status' => 'paid']);

        return back()->with('success', 'Pembayaran berhasil dicatat dan menunggu verifikasi akhir klinik.');
    }

    public function cancelBooking(Booking $booking)
    {
        if ((int) $booking->user_id !== (int) auth()->id()) {
            abort(403);
        }

        if (!in_array($booking->status, ['requested', 'confirmed'], true)) {
            return back()->with('error', 'Janji temu pada status ini tidak dapat dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Janji temu telah dibatalkan.');
    }
}
