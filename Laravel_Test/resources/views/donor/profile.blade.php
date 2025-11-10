@extends('layouts.app')

@push('styles')
<style>
.profile-box {
    max-width: 600px;
    margin: 40px auto;
    background:#fff;
    padding:28px;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,.07);
    border-top:4px solid #c40000;
}
.profile-box h4 {
    font-weight:700;
    color:#c40000;
}
.form-control, .form-select {
    height:42px;
    border-radius:8px;
}
.btn-update {
    background:#c40000;
    color:#fff;
    border:none;
    font-weight:600;
    width:100%;
    height:45px;
    border-radius:8px;
    transition:.2s;
}
.btn-update:hover {
    background:#900000;
}
</style>
@endpush

@section('content')

<div class="profile-box">
    <h4 class="mb-3 text-center">Edit Profile</h4>

    <form method="POST" action="{{ url('/donor/profile/update') }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="fw-semibold">Full Name</label>
            <input type="text" name="name" class="form-control" value="{{ auth()->user()->name }}" required>
        </div>

        <div class="mb-3">
            <label class="fw-semibold">Email Address</label>
            <input type="email" name="email" class="form-control" value="{{ auth()->user()->email }}" required>
        </div>

        <div class="mb-3">
            <label class="fw-semibold">Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ auth()->user()->phone }}" required>
        </div>

        <div class="mb-3">
            <label class="fw-semibold">Blood Group</label>
            <select name="blood_group" class="form-select" required>
                @foreach(['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $bg)
                    <option value="{{ $bg }}" {{ auth()->user()->blood_group == $bg ? 'selected' : '' }}>{{ $bg }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="fw-semibold">City / Area</label>
            <input type="text" name="city" class="form-control" value="{{ auth()->user()->city }}" required>
        </div>

        <button class="btn-update">
            <i class="fa-solid fa-save me-2"></i> Update Profile
        </button>
    </form>
</div>

@endsection
