<?php

namespace App\Http\Controllers;

use App\Models\Bed;
use App\Models\Patient;
use Illuminate\Http\Request;

class BedController extends Controller
{
    public function index()
    {
        $beds = Bed::with('patient')->get();
        return view('beds.index', compact('beds'));
    }

    public function create()
    {
        $patients = Patient::doesntHave('bed')->get(); 
        return view('beds.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bed_number' => 'required|unique:beds',
            'ward_type' => 'required',
            'patient_id' => 'nullable|unique:beds,patient_id'
        ]);

        Bed::create($request->all());

        return redirect()->route('beds.index')->with('success', 'Bed assigned successfully.');
    }

    public function edit(Bed $bed)
    {
        $patients = Patient::doesntHave('bed')->orWhere('id', $bed->patient_id)->get();
        return view('beds.edit', compact('bed', 'patients'));
    }

    public function update(Request $request, Bed $bed)
    {
        $request->validate([
            'bed_number' => 'required|unique:beds,bed_number,' . $bed->id,
            'ward_type' => 'required',
            'patient_id' => 'nullable|unique:beds,patient_id,' . $bed->id
        ]);

        $bed->update($request->all());

        return redirect()->route('beds.index')->with('success', 'Bed updated successfully.');
    }

    public function destroy(Bed $bed)
    {
        $bed->delete();
        return redirect()->route('beds.index')->with('success', 'Bed deleted successfully.');
    }
}
