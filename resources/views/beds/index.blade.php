@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 fw-bold">Beds List</h2>

    <a href="{{ route('beds.create') }}" class="btn btn-primary btn-sm shadow-sm px-4 fw-semibold mb-3">
        ➕ Add Bed
    </a>

    <div class="table-responsive shadow-sm">
        <table id="bedsTable" class="table table-bordered table-hover align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th>ID</th>
                    <th>Bed Number</th>
                    <th>Ward Type</th>
                    <th>Occupied By Patient</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($beds as $bed)
                    <tr class="{{ $bed->patient ? 'table-danger' : 'table-success' }}">
                        <td class="text-center">{{ $bed->id }}</td>
                        <td>{{ $bed->bed_number }}</td>
                        <td>{{ $bed->ward_type }}</td>
                        <td>
                            <span class="fw-semibold">
                                {{ $bed->patient ? $bed->patient->name : 'Available' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('beds.edit', $bed->id) }}" 
                                   class="btn btn-warning btn-sm shadow-sm px-3 fw-semibold">
                                    ✏️ Edit
                                </a>
                                <form action="{{ route('beds.destroy', $bed->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Are you sure you want to delete this bed?')" 
                                            class="btn btn-danger btn-sm shadow-sm px-3 fw-semibold">
                                        🗑️ Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No Beds Found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        $('#bedsTable').DataTable({
            pageLength: 5,
            lengthMenu: [5, 10, 25, 50],
            ordering: true,
            searching: true,
            language: {
                search: "🔍 Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ beds"
            }
        });
    });
</script>
@endpush
