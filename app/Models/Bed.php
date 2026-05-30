<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bed extends Model
{
    use HasFactory;

    protected $fillable = ['bed_number', 'ward_type', 'patient_id'];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
