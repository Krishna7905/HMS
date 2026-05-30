@extends('layouts.app')

@section('content')
<!-- <h2> Edit Patient</h2> -->
<div class="form-card">
    <h3><i class="fas fa-user-md"></i> ✏️ Edit Doctor </h3>
    <form action="{{ route('patients.update', $patient->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-row">
            <label>Full Name</label>
            <input type="text" name="name" value="{{ $patient->name }}" required>
        </div>
        <div class="form-row">
            <label>Age</label>
            <input type="number" name="age" value="{{ $patient->age }}" required>
        </div>
        <div class="form-row">
            <label>Gender</label>
            <select name="gender">
                <option value="Male" {{ $patient->gender == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ $patient->gender == 'Female' ? 'selected' : '' }}>Female</option>
                <option value="Other" {{ $patient->gender == 'Other' ? 'selected' : '' }}>Other</option>
            </select>
        </div>
        <div class="form-row">
            <label>Admit Date</label>
            <input type="date" name="admit_date" required min="{{ date('Y-m-d') }}">
        </div>
        <div class="form-row">
            <label>Disease</label>
            <input type="text" name="disease" value="{{ $patient->disease }}" required>
        </div>
        <div class="form-row">
            <label>Room Number</label>
            <input type="text" name="room_number" value="{{ $patient->room_number }}" required>
        </div>
        <div class="form-row ">
            <div class="mb-3">
                <label>Doctor Assigned</label>
                <select name="doctor_id" class="form-control" required>
                    <option value="">-- Select Doctor --</option>
                    @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}"
                        {{ (isset($patient) && $patient->doctor_id == $doctor->id) ? 'selected' : '' }}>
                        {{ $doctor->name }} ({{ $doctor->specialization }})
                    </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-row"> <label for="status">Patient Status</label>
            <select name="status" id="status" required>
                <option value="Admitted" {{ $patient->status == 'Admitted' ? 'selected' : '' }}>Admitted</option>
                <option value="Under Treatment" {{ $patient->status == 'Under Treatment' ? 'selected' : '' }}>Under Treatment</option>
                <option value="Discharged" {{ $patient->status == 'Discharged' ? 'selected' : '' }}>Discharged</option>
            </select>
        </div>

        {{--<div>
    <label for="bed_id">Select Bed</label>
    <select name="bed_id" id="bed_id" class="form-control">
        <option value="">-- Select Bed --</option>
      @foreach ($beds->where('is_occupied', false) as $bed)
    <option value="{{ $bed->id }}"
        {{ (isset($patient) && $patient->bed_id == $bed->id) ? 'selected' : '' }}>
        {{ $bed->bed_number }} - {{ $bed->ward_name }}
        </option>
        @endforeach

        </select>
</div> --}} <div class="form-row">
    <div class="form-group">
        <label for="discharge_date">Discharge Date</label>
        <input type="date" name="discharge_date" class="form-control" value="{{ $patient->discharge_date }}">
    </div>
</div>



<button type="submit" class="btn-submit">Update Patient</button>
</form>
@endsection