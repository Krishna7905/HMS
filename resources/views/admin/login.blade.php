@extends('layouts.app2')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">

                    <div class="text-center mb-4">
                        <div class="bg-dark text-white rounded-circle d-inline-flex align-items-center justify-content-center shadow" style="width:70px; height:70px;">
                            <i class="bi bi-shield-lock fs-2"></i>
                        </div>
                        <h3 class="mt-3 fw-bold"> Login</h3>

                        <p class="text-muted small">Please enter your credentials to access the panel.</p>

                    </div>
                    <div class="form-group">
                        <label>Select Your Role:</label>
                        <div class="role-options">
                            <label><input type="radio" name="role"  value="staff" required> Staff</label>
                            <label><input type="radio" name="role"  value="patient"> Patient</label>
                        </div>
                    </div>

                    @if(session('error'))
                    <div class="alert alert-danger text-center rounded-3 shadow-sm py-2">{{ session('error') }}</div>
                    @endif

                    <form method="POST" action="{{ route('admin.authenticate') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username</label>
                            <input type="text" name="username" class="form-control form-control-lg rounded-3 shadow-sm" placeholder="Enter username" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <input type="password" id="password" name="password"
                                    class="form-control form-control-lg rounded-start-3 shadow-sm"
                                    placeholder="Enter password" required>
                                <span class="input-group-text bg-white" id="togglePassword" style="cursor: pointer;">
                                    <i class="bi bi-eye-slash" id="eyeIcon"></i>
                                </span>
                            </div>
                        </div>


                        <button class="btn btn-dark w-100 py-2 fw-bold rounded-3 shadow-sm">Login</button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="#" class="text-decoration-none small text-muted">Forgot Password?</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('bi-eye-slash');
            eyeIcon.classList.add('bi-eye');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('bi-eye');
            eyeIcon.classList.add('bi-eye-slash');
        }
    });
</script>

@endsection