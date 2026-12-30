<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adoption extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'animal_id',
        'applicant_name', 'applicant_phone', 'applicant_job', 'applicant_address',
        'home_type', 'has_yard', 'has_fence', 'adults_count', 'children_count', 'other_pets_desc',
        'has_experience', 'daily_time', 'caretaker', 'message',
        'status', 'admin_note'
    ];

    // Relasi ke tabel User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke tabel Animal
    public function animal()
    {
        return $this->belongsTo(Animal::class);
    }

    public function shipment() { return $this->hasOne(\App\Models\Shipment::class); }
}