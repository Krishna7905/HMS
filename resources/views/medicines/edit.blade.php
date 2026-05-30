@extends('layouts.app')

@section('content')
<div class="container">
 <div class="form-card"> <h3><i class="fas fa-user-md"></i> Edit Medicine</h3>
    <form action="{{ route('medicines.update', $medicine->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-row">
            <label>Medicine Name</label>
            <input type="text" name="medicine_name" class="form-control" value="{{ $medicine->medicine_name }}" required>
        </div>

        <div class="form-row">
            <label>Disease</label>
            <input type="text" name="disease" class="form-control" value="{{ $medicine->disease }}" required>
        </div>

        <div class="form-row">
            <label>Type</label>
            <select name="type" class="form-control" required>
                <option value="Tablet" {{ $medicine->type == 'Tablet' ? 'selected' : '' }}>Tablet</option>
                <option value="Syrup" {{ $medicine->type == 'Syrup' ? 'selected' : '' }}>Syrup</option>
                <option value="Powder" {{ $medicine->type == 'Powder' ? 'selected' : '' }}>Powder</option>
            </select>
        </div>

        <div class="form-row">
            <label>Patient</label>
            <select name="patient_id" class="form-control">
                <option value="">-- Select Patient --</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}" {{ $patient->id == $medicine->patient_id ? 'selected' : '' }}>
                        {{ $patient->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button class="btn">Update</button>
            <a href="{{ route('medicines.index') }}" class="back-button">Back</a>
        </div>
    </form>
</div>
@endsection
