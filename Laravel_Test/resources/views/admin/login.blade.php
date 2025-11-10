@extends('layouts.app')

@push('styles')
<style>
.admin-login-box {
    max-width: 450px;
    margin: 60px auto;
    background:#fff;
    padding:35px;
    border-radius:12px;
    box-shadow:0 8px 25px rgba(0,0,0,.08);
    border-top:4px solid #c40000;
}
.admin-login-box h3 {
    font-weight:800;
    color:#c40000;
}
.form-control {
    height:42px;
    border-radius:8px;
}
.btn-admin-login {
    background:#c40000;
    color:#fff;
    border:none;
    font-weight:600;
    width:100%;
    height:45px;
    border-radius:8px;
    transition:.25s;
}
.btn-admin-login:hover {
    background:#900000;
}
.small-link {
    font-size:14px;
    color:#c40000;
    text-decoration:none;
}
.small-link:hover {
    text-decoration:underline;
}
</style>
@endpush

@section('content')

<div class="admin-login-box">

    <div class="text-center mb-3">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR4yPNrGW8sYmwLcYDz4Ei-7chGHvQhI53RpQ&s" width="80">
        <h3 class="mt-2">Admin Login</h3>
        <p class="text-muted small">Authorized access only</p>
    </div>

    <form method="POST" action="{{ url('/admin/login') }}">
        @csrf

        <div class="mb-3">
            <label class="fw-semibold">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="Admin email" required>
        </div>

        <div class="mb-3">
            <label class="fw-semibold">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Admin password" required>
        </div>

        <button type="submit" class="btn-admin-login">
            <i class="fa-solid fa-shield-halved me-2"></i> Login as Admin
        </button>
    </form>

    <div class="text-center mt-3">
        <a href="{{ url('/login') }}" class="small-link">
            <i class="fa-solid fa-arrow-left"></i> Back to User Login
        </a>
    </div>

</div>

@endsection
