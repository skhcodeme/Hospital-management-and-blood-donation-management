@extends('layouts.app')

@push('styles')
<style>
.dashboard-box {
    background:#fff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,.07);
    margin-bottom:25px;
}
.section-title {
    font-weight:700;
    color:#c40000;
    margin-bottom:18px;
}
.card-dash {
    border:0;
    border-radius:12px;
    padding:22px;
    text-align:center;
    box-shadow:0 5px 16px rgba(0,0,0,.08);
    transition:.3s;
    cursor:pointer;
    background:#fff;
}
.card-dash .icon {
    width:55px;height:55px;
    border-radius:50%;
    background:#ffe1e1;
    display:flex;align-items:center;justify-content:center;
    color:#c40000;font-size:22px;
    margin-bottom:12px;
}
.card-dash h6 { font-weight:700; color:#c40000; margin-bottom:4px; }
.card-dash p { font-size:13px; color:#777; }

.card-dash:hover {
    transform:translateY(-5px) scale(1.03);
    box-shadow:0 8px 22px rgba(0,0,0,0.12);
}
</style>
@endpush

@section('content')
<div class="container">

    <div class="dashboard-box">
        <h4 class="section-title">Welcome, {{ auth()->user()->name }} 👋</h4>
        <p class="text-muted mb-1">Blood Group: <strong>{{ auth()->user()->blood_group }}</strong></p>
        <p class="text-muted">City: <strong>{{ auth()->user()->city }}</strong></p>
    </div>

    <div class="row g-3">

        {{-- Edit Profile --}}
        <div class="col-md-4">
            <a href="{{ url('/donor/profile') }}" style="text-decoration:none;">
                <div class="card-dash">
                    <div class="icon"><i class="fa-solid fa-user-pen"></i></div>
                    <h6>Edit Profile</h6>
                    <p>Update your information</p>
                </div>
            </a>
        </div>

        {{-- Donation Status --}}
        <div class="col-md-4">
            <div class="card-dash">
                <div class="icon"><i class="fa-solid fa-heart-circle-check"></i></div>
                <h6>Donation Status</h6>
                <p>Next eligible date in 90 days</p>
            </div>
        </div>

        {{-- Blood Donation Tips --}}
        <div class="col-md-4">
            <div class="card-dash">
                <div class="icon"><i class="fa-solid fa-lightbulb"></i></div>
                <h6>Blood Donation Tips</h6>
                <p>Eat healthy, stay hydrated</p>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
// Card Hover Animation (extra ease feel)
document.querySelectorAll('.card-dash').forEach(card => {
    card.addEventListener('mouseover', () => card.style.transition='.3s');
    card.addEventListener('mouseout', () => card.style.transition='.3s');
});
</script>
@endpush
