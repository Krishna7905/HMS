@extends('layouts.app')

@section('content')
<h2>📋 All Patients</h2>

<table id="patientsTable" class="display">
    <thead>
        <tr>
            <th>Name</th>
            <th>Age</th>
            <th>Disease</th>
            <th>Status</th>
            <th>Admit Date</th>
            <th>Doctor</th>
            <th>Assigned Bed</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($patients as $patient)
        <tr>
            <td>{{ $patient->name }}</td>
            <td>
                @if (is_null($patient->age))
                <span style="color: gray;">Unknown</span>
                @elseif ($patient->age < 18)
                    <span style="color: red;">{{ $patient->age }}</span>
                    @else
                    <span style="color: green;">{{ $patient->age }}</span>
                    @endif
            </td>

            <td>{{ $patient->disease }}</td>
            <td>
                @if (is_null($patient->discharge_date))
                <span style="color: red;">Admitted</span>
                @else
                <span style="color: blue;">Discharged</span>
                @endif
            </td>
            <td>{{ $patient->admit_date }}</td>
            <td>
                @if($patient->doctor)
                <a href="{{ route('doctors.show', $patient->doctor->id) }}" class="doctor-link">
                    {{ $patient->doctor->name }}
                </a>
                @else
                <em>No Doctor Assigned</em>
                @endif
            </td>
            <td>{{ $patient->bed ? $patient->bed->bed_number : 'Not Assigned' }}</td>
            <td>
                <a href="{{ route('patients.show', $patient->id) }}" class="btn" style="text-decoration: none;">👁️</a>
                <a href="{{ route('patients.edit', $patient->id) }}" class="btn edit" style="text-decoration: none;">✏️</a>
                <form action="{{ route('patients.destroy', $patient->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn delete" onclick="return confirm('Delete this patient?')">🗑️</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection