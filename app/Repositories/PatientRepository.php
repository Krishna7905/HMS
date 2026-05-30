<?php

namespace App\Repositories;

use App\Models\Patient;
use App\Models\Bed;
use App\Interfaces\PatientRepositoryInterface;
use Illuminate\Validation\ValidationException;

class PatientRepository implements PatientRepositoryInterface
{
    public function all()
    {
        return Patient::with(['doctor', 'bed'])->get();
    }

    public function find($id)
    {
        return Patient::with(['doctor', 'bed'])->findOrFail($id);
    }

    public function store(array $data)
    {
       
        $patient = Patient::create($data);

     
        if (!empty($data['bed_id'])) {
            Bed::where('id', $data['bed_id'])->update(['is_occupied' => true]);
        }

        return $patient;
    }

    public function update($id, array $data)
    {
        $patient = Patient::findOrFail($id);

        
        if (isset($data['bed_id']) && $data['bed_id'] != $patient->bed_id) {
            if ($patient->bed_id) {
                Bed::where('id', $patient->bed_id)->update(['is_occupied' => false]);
            }
            Bed::where('id', $data['bed_id'])->update(['is_occupied' => true]);
        }

        $patient->update($data);

        if (!empty($data['discharge_date']) && $patient->bed_id) {
            Bed::where('id', $patient->bed_id)->update(['is_occupied' => false]);
        }

        return $patient;
    }

   public function delete($id)
{
    $patient = Patient::findOrFail($id);

    // If patient has a bed, free it
    if ($patient->bed_id) {
        $bed = $patient->bed;
        if ($bed) {
            $bed->is_occupied = false;
            $bed->save();
        }
    }

    return $patient->delete();
}

}
