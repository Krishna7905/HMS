<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicine;
use App\Models\Patient;

class MedicineController extends Controller
{
    public function index()
{
    $medicines = Medicine::all(); 
    return view('medicines.index', compact('medicines'));
}


    public function create()
    {
        $patients = \App\Models\Patient::all(); 
        return view('medicines.create', compact('patients'));
    }

    public function store(Request $request)
{
    $request->validate([
        'medicine_name' => 'required|string|max:255',
        'disease' => 'required|string|max:255',
        'type' => 'required|in:Tablet,Syrup,Powder',
        'patient_id' => 'required|integer|exists:patients,id'
    ]);

    Medicine::create($request->all());

    return redirect()->route('medicines.index')->with('success', 'Medicine added successfully.');
}


    public function edit($id)
    {
        $medicine = Medicine::findOrFail($id);
        $patients = \App\Models\Patient::all();
        return view('medicines.edit', compact('medicine', 'patients'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'medicine_name' => 'required|string|max:255',
            'disease' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'patient_id' => 'nullable|integer'
        ]);

        $medicine = Medicine::findOrFail($id);
        $medicine->update($request->all());

        return redirect()->route('medicines.index')->with('success', 'Medicine updated successfully.');
    }

    public function destroy($id)
    {
        $medicine = Medicine::findOrFail($id);
        $medicine->delete();
        return redirect()->route('medicines.index')->with('success', 'Medicine deleted successfully.');
    }
}
