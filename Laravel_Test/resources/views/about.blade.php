@extends('layouts.app')

@push('styles')
<style>
.about-section {
    background:#fff;
    padding:35px;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,.07);
}
.about-title {
    font-weight:800;
    color:#c40000;
    font-size:26px;
}
.about-text {
    font-size:15px;
    color:#555;
    line-height:1.8;
    margin-top:10px;
}
.icon-box {
    text-align:center;
    padding:20px;
    border-radius:10px;
    box-shadow:0 4px 14px rgba(0,0,0,.08);
    transition:.25s;
    background:#fff;
}
.icon-box:hover {
    transform:translateY(-5px);
}
.icon-box i {
    font-size:30px;
    color:#c40000;
    margin-bottom:10px;
}
.icon-title {
    font-size:18px;
    font-weight:700;
    color:#c40000;
}
.mission-box {
    padding:25px;
    border-left:4px solid #c40000;
    background:#fff;
    border-radius:8px;
}
</style>
@endpush

@section('content')

<div class="container mb-5">

    <div class="about-section mb-4">
        <h2 class="about-title text-center mb-2">About Our Blood Donation System</h2>
        <p class="about-text">
            Our Online Blood Donation & Management System is designed to connect generous blood donors with people in urgent need.
            This platform allows users to register as donors, search for available donors based on blood group and location, 
            and support emergency blood requirements quickly and efficiently.
        </p>
        <p class="about-text">
            Every drop of blood can save a life — and your contribution matters. 
            We aim to build a digital bridge that brings hope, health, and happiness to those who need it.
        </p>
    </div>

    <h5 class="fw-bold mb-3">Why Blood Donation?</h5>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="icon-box">
                <i class="fa-solid fa-heart-pulse"></i>
                <div class="icon-title">Saves Lives</div>
                <p class="small text-muted">One unit of blood can save up to three lives.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="icon-box">
                <i class="fa-solid fa-hands-holding-heart"></i>
                <div class="icon-title">Spreads Kindness</div>
                <p class="small text-muted">Giving blood means giving hope & kindness to humanity.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="icon-box">
                <i class="fa-solid fa-users"></i>
                <div class="icon-title">Community Support</div>
                <p class="small text-muted">Helps patients, hospitals, and emergency situations.</p>
            </div>
        </div>
    </div>

    <div class="mission-box mb-4">
        <h5 class="fw-bold text-danger mb-2">Our Mission</h5>
        <p class="about-text mb-2">
            To create a reliable and fast blood donation network accessible to everyone.
        </p>
        <p class="about-text">
            We encourage a healthier society by building awareness about voluntary blood donation.
        </p>
    </div>

    <div class="text-center mt-3">
        <a href="{{ url('/register-donor') }}" class="btn btn-danger px-4 py-2 fw-bold"
            style="border-radius:8px;">Become a Donor</a>
    </div>

</div>

@endsection
