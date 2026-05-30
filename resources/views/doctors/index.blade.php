@extends('layouts.app')

@section('content')
<h2 class="page-title">👨‍⚕️ All Doctors</h2>
<a href="{{ route('doctors.create') }}" class="add-btn">➕ Add Doctor</a>

<div class="table-container">
    <table id="doctorsTable" class="table-custom">
        <thead>
            <tr>
                <th>Name</th>
                <th>Specialization</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($doctors as $doctor)
            <tr>
                <td>{{ $doctor->name }}</td>
                <td>{{ $doctor->specialization }}</td>
                <td>{{ $doctor->phone }}</td>
                <td class="action-btns">
                    <a href="{{ route('doctors.show', $doctor) }}" class="btn view">👁️</a>
                    <a href="{{ route('doctors.edit', $doctor) }}" class="btn edit">✏️</a>
                    <form method="POST" action="{{ route('doctors.destroy', $doctor) }}" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn delete" onclick="return confirm('Delete doctor?')">🗑️</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function () {
        $('#doctorsTable').DataTable({
            pageLength: 5,
            lengthMenu: [5, 10, 25, 50],
            ordering: true,
            searching: true,
            language: {
                search: "🔍 Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ doctors"
            }
        });
    });
</script>

<style>
    .page-title {
        font-size: 26px;
        font-weight: bold;
        margin-bottom: 15px;
        color: #2c3e50;
    }

    .add-btn {
        display: inline-block;
        margin-bottom: 15px;
        padding: 10px 18px;
        background: #3498db;
        color: white;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s;
    }
    .add-btn:hover {
        background: #2980b9;
    }

    .table-container {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    table.table-custom {
        width: 100%;
        border-collapse: collapse;
    }
    table.table-custom thead {
        background: #3498db;
        color: white;
    }
    table.table-custom th, table.table-custom td {
        padding: 12px;
        text-align: left;
    }
    table.table-custom tbody tr:nth-child(even) {
        background: #f8f9fa;
    }
    table.table-custom tbody tr:hover {
        background: #ecf6fd;
    }

    
    
    
</style>
@endsection
