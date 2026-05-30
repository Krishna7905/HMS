@extends('layouts.app2')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 fw-bold text-center">🏥 Admin Dashboard</h2>
    <div class="row g-4 text-center">

        <div class="col-md-3">
            <div class="card shadow border-0 dashboard-card bg-gradient-primary text-white">
                <div class="card-body">
                    <i class="fas fa-user-injured fa-2x mb-2"></i>
                    <h5 class="fw-bold">Patients</h5>
                    <h3>{{ $patients }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0 dashboard-card bg-gradient-success text-white">
                <div class="card-body">
                    <i class="fas fa-user-md fa-2x mb-2"></i>
                    <h5 class="fw-bold">Doctors</h5>
                    <h3>{{ $doctors }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0 dashboard-card bg-gradient-warning text-white">
                <div class="card-body">
                    <i class="fas fa-pills fa-2x mb-2"></i>
                    <h5 class="fw-bold">Medicines</h5>
                    <h3>{{ $medicines }}</h3>
                </div>
            </div>
        </div>

       
        <div class="col-md-3">
            <div class="card shadow border-0 dashboard-card bg-gradient-danger text-white">
                <div class="card-body">
                    <i class="fas fa-procedures fa-2x mb-2"></i>
                    <h5 class="fw-bold">Beds</h5>
                    <h3>{{ $beds }}</h3>
                </div>
            </div>
        </div>
    </div>

 
    <h4 class="mt-5 fw-bold">🔧 Manage Records</h4>
    <div class="row g-3 mt-3">
        <div class="col-md-3">
            <a href="{{ route('patients.index') }}" class="btn btn-outline-primary w-100">
                <i class="fas fa-user-injured"></i> Manage Patients
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('doctors.index') }}" class="btn btn-outline-success w-100">
                <i class="fas fa-user-md"></i> Manage Doctors
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('medicines.index') }}" class="btn btn-outline-warning w-100">
                <i class="fas fa-pills"></i> Manage Medicines
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('beds.index') }}" class="btn btn-outline-danger w-100">
                <i class="fas fa-procedures"></i> Manage Beds
            </a>
        </div>
    </div>
</div>


<style>
    .dashboard-card {
        transition: transform 0.2s, box-shadow 0.2s;
        cursor: pointer;
    }
    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }
    .bg-gradient-primary { background: linear-gradient(45deg, #007bff, #0056b3); }
    .bg-gradient-success { background: linear-gradient(45deg, #28a745, #1e7e34); }
    .bg-gradient-warning { background: linear-gradient(45deg, #ffc107, #e0a800); }
    .bg-gradient-danger { background: linear-gradient(45deg, #dc3545, #a71d2a); }
</style>
@endsection
