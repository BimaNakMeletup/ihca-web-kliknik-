<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainerLeave extends Model
{
    protected $table = 'trainer_leaves';
    protected $fillable = ['trainer_id', 'start_date', 'end_date', 'reason', 'photo_path', 'status'];

    // Relasi ke User (Trainer)
    public function trainer() {
        return $this->belongsTo(User::class, 'trainer_id');
    }
}
