@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Invoice for {{ $bill->patient->name }}</h2>
    <table class="table table-bordered">
        <tr><th>Ward Type</th><td>{{ $bill->ward_type }}</td></tr>
        <tr><th>Ward Charge</th><td>{{ $bill->ward_charge }}</td></tr>
        <tr><th>Doctor Fee</th><td>{{ $bill->doctor_fee }}</td></tr>
        <tr><th>Medicine Charge</th><td>{{ $bill->medicine_charge }}</td></tr>
        <tr><th>Test Charge</th><td>{{ $bill->test_charge }}</td></tr>
        <tr><th>Other Charge</th><td>{{ $bill->other_charge }}</td></tr>
        <tr><th>Total</th><td><strong>{{ $bill->total_amount }}</strong></td></tr>
        <tr><th>Status</th><td>{{ $bill->status }}</td></tr>
    </table>

    <a href="{{ route('bills.download', $bill->id) }}" class="btn btn-success">
        Download PDF
    </a>
</div>
@endsection
