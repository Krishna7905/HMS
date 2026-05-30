@extends('layouts.app')

@section('content')

@if ($errors->any())
<div style="color: red; margin-bottom: 15px;">
    <strong>There were some problems with your input:</strong>
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<div class="form-card">
    <h3><i class="fas fa-user-md"></i> ✏️ Edit Doctor ({{ $doctor->name }})</h3>
    <form action="{{ route('doctors.update', $doctor->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-row">
            <label>Doctor Name</label>
            <input type="text" name="name" value="{{ $doctor->name }}" required>
        </div>

        <div class="form-row">
            <label>Specialization</label>
            <select name="specialization" required>
                <option value="">-- Select Specialization --</option>
                <option value="General Physician" {{ old('specialization') == 'General Physician' ? 'selected' : '' }}>General Physician</option>
                <option value="Cardiologist" {{ old('specialization') == 'Cardiologist' ? 'selected' : '' }}>Cardiologist</option>
                <option value="Dermatologist" {{ old('specialization') == 'Dermatologist' ? 'selected' : '' }}>Dermatologist</option>
                <option value="Neurologist" {{ old('specialization') == 'Neurologist' ? 'selected' : '' }}>Neurologist</option>
                <option value="Orthopedic" {{ old('specialization') == 'Orthopedic' ? 'selected' : '' }}>Orthopedic</option>
                <option value="Pediatrician" {{ old('specialization') == 'Pediatrician' ? 'selected' : '' }}>Pediatrician</option>
                <option value="Gynecologist" {{ old('specialization') == 'Gynecologist' ? 'selected' : '' }}>Gynecologist</option>
                <option value="Psychiatrist" {{ old('specialization') == 'Psychiatrist' ? 'selected' : '' }}>Psychiatrist</option>
                <option value="ENT Specialist" {{ old('specialization') == 'ENT Specialist' ? 'selected' : '' }}>ENT Specialist</option>
                <option value="Oncologist" {{ old('specialization') == 'Oncologist' ? 'selected' : '' }}>Oncologist</option>
                <option value="Dentist" {{ old('specialization') == 'Dentist' ? 'selected' : '' }}>Dentist</option>
                <option value="Ophthalmologist" {{ old('specialization') == 'Ophthalmologist' ? 'selected' : '' }}>Ophthalmologist</option>
            </select>
        </div>

        <div class="form-row">
            <label>Phone</label>
            <input type="text" name="phone" value="{{ $doctor->phone }}" required>
        </div>

        <button type="submit" class="btn-submit">Update</button>
    </form>
</div>
@endsection