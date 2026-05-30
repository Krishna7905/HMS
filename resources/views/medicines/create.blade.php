@extends('layouts.app')

@section('content')
<div class="container">
<div class="form-card"> <h3><i class="fas fa-user-md"></i> Add New Medicines</h3>
    <form action="{{ route('medicines.store') }}" method="POST">
        @csrf

        <div class="form-row">
            <label>Medicine Name</label>
            <input type="text" name="medicine_name" class="form-control" required>
        </div>

        <div class="form-row">
            <label>Disease</label>
            <input type="text" name="disease" class="form-control" required>
        </div>

        <div class="form-row">
            <label>Type</label>
            <select name="type" class="form-control" required>
                <option value="">-- Select Type --</option>
                <option value="Tablet">Tablet</option>
                <option value="Syrup">Syrup</option>
                <option value="Powder">Powder</option>
            </select>
        </div>

        <div class="form-row">
            <label>Patient</label>
            <select name="patient_id" class="form-control">
                <option value="">-- Select Patient --</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}">{{ $patient->name }}</option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button class="btn">Save</button>
            <a href="{{ route('medicines.index') }}" class="back-button">Back</a>
        </div>
    </form> </div>
</div>
@endsection
