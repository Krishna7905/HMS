@extends('layouts.app')

@section('content')
<div class="card-details">
    <div class="card-header">
        <h2>🧑‍⚕️ Patient Details</h2>
        <a href="{{ route('patients.index') }}" class="back-btn">← Back to Patients</a>
    </div>
    <hr>
    <div class="card-body">
        <p><strong>Full Name:</strong> <span>{{ $patient->name }}</span></p>
        <p><strong>Age:</strong> <span>{{ $patient->age }}</span></p>
        <p><strong>Gender:</strong> <span>{{ $patient->gender }}</span></p>
        <p><strong>Admit Date:</strong> <span>{{ \Carbon\Carbon::parse($patient->admit_date)->format('d M Y') }}</span></p>
        <p><strong>Disease:</strong> <span>{{ $patient->disease }}</span></p>
        <p><strong>Doctor:</strong> <span>{{ $patient->doctor ? $patient->doctor->name : 'N/A' }}</span></p>
        <p><strong>Status:</strong> <span>{{ ucfirst($patient->status) }}</span></p>
        
        <p><strong>Medicines:</strong> 
            @if($patient->medicines->isEmpty())
                <span>No medicines assigned.</span>
            @else
                <ul>
                    @foreach($patient->medicines as $medicine)
                        <li>{{ $medicine->medicine_name }} ({{ $medicine->type }})</li>
                    @endforeach
                </ul>
            @endif
        </p>

        <p><strong>Discharge Date:</strong> 
            <span>{{ $patient->discharge_date ? \Carbon\Carbon::parse($patient->discharge_date)->format('d M Y') : 'N/A' }}</span>
        </p>
    </div> 

</div>  <a href="{{ route('patients.bill.create', $patient->id) }}" class="btn btn-success">
   Generate Bill
</a>
@endsection
