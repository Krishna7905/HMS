@extends('layouts.app')

@section('content')

<div class="form-card">
    <h3><i class="fas fa-user-md"></i> Add New Patient</h3>
    <form action="{{ route('patients.store') }}" method="POST">
        @csrf
        <div class="form-row">
            <label>Full Name</label>
            <input type="text" name="name" placeholder="Enter patient's full name" required>
        </div>
        <div class="form-row">
            <label>Age</label>
            <input type="number" name="age" min="0" placeholder="Patient age" required>
        </div>
        <div class="form-row">
            <label>Gender</label>
            <select name="gender" required>
                <option value="" disabled selected>Select gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
        </div>
        <div class="form-row">
            <label>Admit Date</label>
            <input type="date" name="admit_date" required min="{{ date('Y-m-d') }}">
        </div>

        <div class="form-row">
            <label>Disease</label>
            <input type="text" name="disease" placeholder="Disease or reason for admission" required>

        </div>


        <div class="form-row">
            <label>Room Number</label>
            <input type="text" name="room_number" placeholder="e.g., 302B" required>
        </div>
        <div class="form-row">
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
                <option value="Admitted">Admitted</option>
                <option value="Under Treatment">Under Treatment</option>
                <option value="Discharged">Discharged</option>
            </select>

        </div>
        {{-- <div>
     <label for="bed_id">Select Bed</label>
   <select name="bed_id" id="bed_id" class="form-control">
    <option value="">-- Select Bed --</option>
    @foreach ($beds as $bed)
        <option value="{{ $bed->id }}">{{ $bed->bed_number }} - {{ $bed->ward_name }}</option> -->
        @endforeach
        </select>


</div> --}}

<button type="submit" class="btn-submit"> Save Patient Record</button>
</form>
</div>
@endsection