<?php

// app/Models/Bill.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $fillable = [
        'patient_id', 'ward_type', 'ward_charge', 'doctor_fee',
        'medicine_charge', 'test_charge', 'other_charge',
        'total_amount', 'status'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}

