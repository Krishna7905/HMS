<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'age', 
         'gender', 
        'admit_date',
        'disease',
        'status',
        'doctor_id',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }   
     public function bed()
    {
        return $this->hasOne(Bed::class);
    }
 public function medicines()
{
    return $this->hasMany(Medicine::class);
}
// app/Models/Patient.php
public function bill()
{
    return $this->hasOne(Bill::class);
}

}
