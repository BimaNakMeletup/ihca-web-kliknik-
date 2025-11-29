<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    
    // Field yang boleh diisi (wajib untuk Booking::create)
    protected $fillable = [
        'user_id', 
        'schedule_id', 
        'sub_service_id', 
        'booking_date', 
        'status',
        'price_paid' // <-- PASTIKAN INI ADA
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // ... pastikan Anda juga memiliki relasi schedule() dan subService()
    public function schedule()
    {
        return $this->belongsTo(Schedule::class, 'schedule_id');
    }
    
    public function subService()
    {
        return $this->belongsTo(SubService::class, 'sub_service_id');
    }
    // ... (Relasi lain)
}