<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ClassSchedule;

class Lab extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'location',
        'capacity',
        'status',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'lab_name', 'name');
    }

    public function classSchedules()
    {
        return $this->hasMany(ClassSchedule::class, 'lab_name', 'name');
    }
}
