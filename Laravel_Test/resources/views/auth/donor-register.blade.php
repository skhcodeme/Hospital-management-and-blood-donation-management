@extends('layouts.app')

@push('styles')
<style>
    .register-box {
        max-width: 700px;
        margin: 50px auto;
        background: #ffffff;
        padding: 35px;
        border-radius: 14px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        border-top: 4px solid #c40000;
    }
    .register-box h3 { font-weight: 800; color: #c40000; }
    .form-control, .form-select { height: 42px; border-radius: 8px; }
    .btn-register {
        background: #c40000; border:none; color:#fff; font-weight:600;
        width:100%; height:45px; border-radius:8px; transition:.2s;
    }
    .btn-register:hover { background:#900000; }
    .link-small { color:#c40000; font-size:14px; }
</style>
@endpush

@section('content')
<div class="register-box">
    <div class="text-center mb-3">
        <img src="https://media.istockphoto.com/id/2132982624/vector/drops-of-red-blood.jpg?s=612x612&w=0&k=20&c=11SLTgYywUX1YgtVSE8lqUXKJV_luvmy7-SKJyia31g=" width="70">
        <h3 class="mt-2">Donor Registration</h3>
        <p class="text-muted small">Become a lifesaver by donating blood</p>
    </div>

    <form method="POST" action="{{ url('/register-donor') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Full Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="Enter email" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Phone Number</label>
            <input type="text" name="phone" class="form-control" placeholder="Enter phone number" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Create password" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Blood Group</label>
            <select name="blood_group" class="form-select" required>
                <option value="" selected disabled>Select blood group</option>
                <option>A+</option><option>A-</option>
                <option>B+</option><option>B-</option>
                <option>O+</option><option>O-</option>
                <option>AB+</option><option>AB-</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">City/Area</label>
            <input type="text" name="city" class="form-control" placeholder="Enter your city/area" required>
        </div>

        <button type="submit" class="btn-register">
            <i class="fa-solid fa-user-plus me-2"></i> Register as Donor
        </button>
    </form>

    <div class="text-center mt-3">
        <small>Already have an account?</small>
        <a href="{{ url('/login') }}" class="link-small fw-bold">Login</a>
    </div>
</div>
@endsection
