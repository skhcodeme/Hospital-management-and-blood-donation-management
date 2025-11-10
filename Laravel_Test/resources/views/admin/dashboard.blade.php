@extends('layouts.app')

@push('styles')
<style>
.admin-box {
    background:#fff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 6px 16px rgba(0,0,0,.08);
    margin-bottom:25px;
}
.card-admin {
    background:#fff;
    padding:22px;
    border-radius:12px;
    box-shadow:0 5px 14px rgba(0,0,0,.08);
    text-align:center;
    transition:.25s;
}
.card-admin:hover { transform:translateY(-4px); }
.card-admin .icon {
    width:55px;height:55px;border-radius:50%;
    background:#ffe1e1;
    display:flex;align-items:center;justify-content:center;
    color:#c40000;font-size:22px;margin:0 auto 10px;
}
</style>
@endpush

@section('content')
<div class="container">

    <div class="admin-box">
        <h4 class="fw-bold mb-2" style="color:#c40000;">Admin Dashboard</h4>
        <p class="text-muted mb-0">Manage donors, requests, and system data</p>
    </div>

    <div class="row g-3">

        <div class="col-md-4">
            <a href="{{ url('/admin/donors') }}" style="text-decoration:none;">
                <div class="card-admin">
                    <div class="icon"><i class="fa-solid fa-users"></i></div>
                    <h6 class="fw-bold text-danger mb-1">Total Donors</h6>
                    <p class="small text-muted mb-1">Manage donor records</p>
                    <span class="badge bg-danger">{{ $donorsCount }}</span>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="#" style="text-decoration:none;">
                <div class="card-admin">
                    <div class="icon"><i class="fa-solid fa-hand-holding-medical"></i></div>
                    <h6 class="fw-bold text-danger mb-1">Requests</h6>
                    <p class="small text-muted mb-1">Emergency requests</p>
                    <span class="badge bg-danger">{{ $pendingRequests }} Pending</span>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="#" style="text-decoration:none;">
                <div class="card-admin">
                    <div class="icon"><i class="fa-solid fa-database"></i></div>
                    <h6 class="fw-bold text-danger mb-1">Blood Stock</h6>
                    <p class="small text-muted mb-1">Check inventory</p>
                    <span class="badge bg-dark">{{ $bloodStock }}</span>
                </div>
            </a>
        </div>

    </div>

    <div class="mt-4 text-center">
        <a href="{{ url('/admin/logout') }}" class="btn btn-danger btn-sm">
            <i class="fa-solid fa-right-from-bracket"></i> Logout Admin
        </a>
    </div>

</div>
@endsection
