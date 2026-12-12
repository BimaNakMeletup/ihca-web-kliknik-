<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    // Relasi untuk menghitung booking aktif
    public function bookings()
    {
        return $this->hasMany(Booking::class)->whereNotIn('status', ['rejected', 'cancelled', 'failed']);
    }

    // Mengambil data Trainer dari tabel users
    public function trainer()
    {
        // trainer_id di schedules merujuk ke id di users
        return $this->belongsTo(User::class, 'trainer_id'); 
    }
}