@extends('layouts.app')

@section('content')
<div class="container">

    <a href="{{ route('medicines.create') }}" class="btn" style="margin-bottom: 15px;">Add Medicine</a>



    <table id="medicineTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Medicine Name</th>
                <th>Disease</th>
                <th>Type</th>
                <th>Patient</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($medicines as $medicine)
                <tr>
                    <td>{{ $medicine->id }}</td>
                    <td>{{ $medicine->medicine_name }}</td>
                    <td>{{ $medicine->disease }}</td>
                    <td>{{ $medicine->type }}</td>
                    <td>{{ optional($medicine->patient)->name }}</td>
                    <td class="table-actions">
                        <a href="{{ route('medicines.edit', $medicine->id) }}" class="btn-edit">Edit</a>
                        <form action="{{ route('medicines.destroy', $medicine->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Delete this medicine?')" class="btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    $(document).ready(function () {
        $('#medicineTable').DataTable();
    });
</script>  <style>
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
