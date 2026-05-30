@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="fw-bold mb-4">Edit Bed</h2>

    @if($errors->any())
        <div class="alert alert-danger shadow-sm">
            <strong>Error!</strong> Please fix the following issues:
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('beds.update', $bed->id) }}" method="POST" class="shadow-sm p-4 rounded bg-light">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-semibold">Bed Number</label>
            <input type="text" name="bed_number" class="form-control" value="{{ old('bed_number', $bed->bed_number) }}" required>
        </div>
       <div class="mb-3">
    <label class="form-label fw-semibold">Ward Type</label>
    <select name="ward_type" class="form-select" required>
        <option value="">-- Select Ward Type --</option>
        <option value="General" {{ old('ward_type') == 'General' ? 'selected' : '' }}>General</option>
        <option value="Semi-Private" {{ old('ward_type') == 'Semi-Private' ? 'selected' : '' }}>Semi-Private</option>
        <option value="Private" {{ old('ward_type') == 'Private' ? 'selected' : '' }}>Private</option>
        <option value="ICU" {{ old('ward_type') == 'ICU' ? 'selected' : '' }}>ICU</option>
        <option value="Emergency" {{ old('ward_type') == 'Emergency' ? 'selected' : '' }}>Emergency</option>
    </select>
</div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Assign to Patient</label>
            <select name="patient_id" class="form-select">
                <option value="">-- Not Assigned --</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}" 
                        {{ old('patient_id', $bed->patient_id) == $patient->id ? 'selected' : '' }}>
                        {{ $patient->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success btn-sm shadow-sm px-4 fw-semibold">
                Update Bed
            </button>
            <a href="{{ route('beds.index') }}" class="btn btn-secondary btn-sm shadow-sm px-4 fw-semibold">
                 Back
            </a>
        </div>
    </form>
</div>
@endsection
