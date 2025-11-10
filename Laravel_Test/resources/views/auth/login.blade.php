@extends('layouts.app')

@push('styles')
<style>
    .login-box {
        max-width: 700px;
        margin: 60px auto;
        background: #ffffff;
        padding: 35px;
        border-radius: 14px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        border-top: 4px solid #c40000;
    }
    .login-box h3 {
        font-weight: 800;
        color: #c40000;
    }
    .form-control {
        height: 42px;
        border-radius: 8px;
    }
    .btn-login-submit {
        background: #c40000;
        border: none;
        color: #fff;
        font-weight: 600;
        width: 100%;
        height: 45px;
        border-radius: 8px;
        transition: .2s;
    }
    .btn-login-submit:hover {
        background: #900000;
    }
    .link-small {
        color: #c40000;
        font-size: 14px;
        text-decoration: none;
    }
    .link-small:hover {
        text-decoration: underline;
    }
</style>
@endpush

@section('content')
<div class="login-box">
    <div class="text-center mb-3">
        <img src="https://media.istockphoto.com/id/2132982624/vector/drops-of-red-blood.jpg?s=612x612&w=0&k=20&c=11SLTgYywUX1YgtVSE8lqUXKJV_luvmy7-SKJyia31g=" width="70">
        <h3 class="mt-2">Welcome Back</h3>
        <p class="text-muted small">Login to continue</p>
    </div>

    <form method="POST" action="{{ url('/login') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter email" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>

        <button type="submit" class="btn-login-submit">
            <i class="fa-solid fa-right-to-bracket me-2"></i> Login
        </button>
    </form>

    <div class="text-center mt-3">
        <a href="#" class="link-small">Forgot password?</a>
        <br>
        <small>Don't have an account?</small> 
        <a href="{{ url('/register-donor') }}" class="link-small fw-bold">Register</a>
    </div>

</div>
@endsection
