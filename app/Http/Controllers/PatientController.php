<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\PatientRepositoryInterface;
use App\Models\Doctor;

class PatientController extends Controller
{
    protected $patientRepo;

    public function __construct(PatientRepositoryInterface $patientRepo)
    {
        $this->patientRepo = $patientRepo;
    }

    public function index()
    {
        $patients = $this->patientRepo->all()->load('doctor');
        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        $doctors = Doctor::all();
        return view('patients.create', compact('doctors'));
    }

    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'name'       => 'required|string|max:255',
            'age'        => 'required|integer|min:0',
            'gender'     => 'required|in:Male,Female,Other',
            'admit_date' => 'required|date|after_or_equal:today',
            'disease'    => 'required|string|max:255',
            'doctor_id'  => 'required|exists:doctors,id',
            'status'     => 'required|in:Admitted,Discharged,Under-Treatment',
        ]);

        $this->patientRepo->store($request->all());

        return redirect()
            ->route('patients.index')
            ->with('success', 'Patient added successfully!');
    }

    public function show($id)
{
    $patient = $this->patientRepo->find($id);
    $patient->load('medicines'); 
    return view('patients.show', compact('patient'));
}


    public function edit($id)
    {
        $patient = $this->patientRepo->find($id);
        $doctors = Doctor::all();
        return view('patients.edit', compact('patient', 'doctors'));
    }

    public function update(Request $request, $id)
    {
        
        $request->validate([
            'name'       => 'required|string|max:255',
            'age'        => 'required|integer|min:0',
            'admit_date' => 'required|date|after_or_equal:today',
            'disease'    => 'required|string|max:255',
            'doctor_id'  => 'required|exists:doctors,id',
            'status'     => 'required|in:Admitted,Discharged,Under-Treatment',
        ]);

        $this->patientRepo->update($id, $request->all());

        return redirect()
            ->route('patients.index')
            ->with('success', 'Patient updated successfully!');
    }

    public function destroy($id)
{
    try {
        $this->patientRepo->delete($id);
        return redirect()->route('patients.index')->with('success', 'Patient deleted successfully.');
    } catch (\Exception $e) {
        return redirect()->route('patients.index')->with('error', $e->getMessage());
    }
}

}
