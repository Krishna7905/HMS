<?php

// app/Http/Controllers/BillController.php
namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Patient;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BillController extends Controller
{
    public function create($patient_id)
    {
        $patient = Patient::findOrFail($patient_id);
        return view('bills.create', compact('patient'));
    }

    public function store(Request $request, $patient_id)
    {
        $patient = Patient::findOrFail($patient_id);

        $data = $request->validate([
            'ward_type' => 'required',
            'ward_charge' => 'required|numeric',
            'doctor_fee' => 'required|numeric',
            'medicine_charge' => 'required|numeric',
            'test_charge' => 'required|numeric',
            'other_charge' => 'nullable|numeric',
            'status' => 'required'
        ]);

        $data['total_amount'] = 
            $data['ward_charge'] + $data['doctor_fee'] +
            $data['medicine_charge'] + $data['test_charge'] +
            ($data['other_charge'] ?? 0);

        $data['patient_id'] = $patient_id;

        $bill = Bill::create($data);

        return redirect()->route('bills.show', $bill->id)
                         ->with('success', 'Bill generated successfully.');
    }

    public function show(Bill $bill)
    {
        return view('bills.show', compact('bill'));
    }

    public function download(Bill $bill)
    {
        $pdf = Pdf::loadView('bills.invoice', compact('bill'));
        return $pdf->download('Invoice-'.$bill->patient->name.'.pdf');
    }
}
