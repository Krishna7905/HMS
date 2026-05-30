@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Bill for {{ $patient->name }}</h2>
    <form action="{{ route('patients.bill.store', $patient->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Ward Type</label>
            <select id="ward_type" name="ward_type" class="form-control" required>
                <option value="">--Select Ward--</option>
                <option value="General">General Ward</option>
                <option value="Semi">Semi-Private</option>
                <option value="Private">Private Ward</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Ward Charge</label>
            <input type="number" id="ward_charge" name="ward_charge" class="form-control" readonly>
        </div>

        <div class="mb-3">
            <label>Doctor Fee</label>
            <input type="number" name="doctor_fee" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Medicine Charge</label>
            <input type="number" name="medicine_charge" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Test Charge</label>
            <input type="number" name="test_charge" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Medicines</label>
            <input type="number" name="other_charge" class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="Unpaid">Unpaid</option>
                <option value="Partially Paid">Partially Paid</option>
                <option value="Paid">Paid</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary w-100">Generate Bill</button>
    </form>
</div>

<script>
document.getElementById('ward_type').addEventListener('change', function() {
    let charge = 0;
    if (this.value === 'General') charge = 500;
    if (this.value === 'Semi') charge = 1000;
    if (this.value === 'Private') charge = 2000;
    document.getElementById('ward_charge').value = charge;
});
</script>
@endsection
