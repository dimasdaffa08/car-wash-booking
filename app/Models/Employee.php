<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'first_name',
        'last_name',
        'available_date',
        'available_time',
        'status',
    ];

    protected $casts = [
        'available_date' => 'date',
    ];

    public function appointment()
    {
        return $this->hasOne(Appointment::class);
    }
}
