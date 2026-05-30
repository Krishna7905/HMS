@extends('layouts.app')

@section('content')
<div class="hospital-card">
    <div class="hospital-header">
        <h2>👨‍⚕️ Doctor Details</h2>
        <a href="{{ route('doctors.index') }}" class="btn-back">← Back to Doctors</a>
    </div>

    <div class="hospital-details">
        <div class="detail-row">
            <span class="detail-label">Full Name:</span>
            <span class="detail-value">{{ $doctor->name }}</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Specialization:</span>
            <span class="detail-value">{{ $doctor->specialization }}</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Contact:</span>
            <span class="detail-value">{{ $doctor->phone ?? 'Not Provided' }}</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Joined On:</span>
            <span class="detail-value">{{ $doctor->created_at->format('d M Y') }}</span>
        </div>
    </div>
</div>

{{-- ✅ Patients List --}}
<div class="hospital-card mt-4">
    <div class="hospital-header">
        <h3>🧑‍🤝‍🧑 Patients Assigned</h3>
    </div>

    @if($doctor->patients->count() > 0)
        <table class="hospital-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Patient Name</th>
                    <th>Age</th>
                    <th>Disease</th>
                    <th>Admit Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($doctor->patients as $index => $patient)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $patient->name }}</td>
                        <td>{{ $patient->age }}</td>
                        <td>{{ $patient->disease }}</td>
                        <td>{{ $patient->admit_date }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No patients are currently assigned to this doctor.</p>
    @endif
</div>
@endsection
