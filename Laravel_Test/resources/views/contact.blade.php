@extends('layouts.app')

@push('styles')
<style>
.contact-box {
    background:#fff;
    padding:35px;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
}
.contact-title {
    font-weight:800;
    color:#c40000;
    font-size:26px;
}
.info-box {
    background:#fff;
    padding:18px;
    border-radius:10px;
    box-shadow:0 4px 14px rgba(0,0,0,0.08);
}
.info-box i {
    color:#c40000;
    font-size:22px;
    margin-right:8px;
}
.team-card {
    border-radius:12px;
    padding:20px;
    box-shadow:0 5px 16px rgba(0,0,0,.08);
    text-align:center;
    background:white;
}
.team-card:hover {
    transform:translateY(-5px);
    transition:.25s;
}
</style>
@endpush

@section('content')

<div class="container mb-5">

    {{-- Contact Heading --}}
    <div class="contact-box mb-4">
        <h2 class="contact-title text-center mb-3">Contact Us</h2>
        <p class="text-muted text-center">
            Reach out to us for blood donation support, emergency assistance, or any questions.
        </p>
    </div>

    {{-- Contact Details --}}
    <div class="row g-4">

        <div class="col-md-6">
            <div class="info-box">
                <h5 class="fw-bold mb-3 text-danger"><i class="fa-solid fa-address-book"></i> Contact Information</h5>

                <p><i class="fa-solid fa-user"></i> <strong>Main Contact:</strong> Md Shaon Sheikh</p>
                <p><i class="fa-solid fa-phone"></i> <strong>Phone:</strong> +91 9501637239</p>
                <p><i class="fa-solid fa-envelope"></i> <strong>Email:</strong> shaon6947@gmail.com</p>
                <p><i class="fa-solid fa-location-dot"></i> <strong>Location:</strong> Chandigarh, India</p>

                {{-- WhatsApp Button --}}
                <div class="text-center mt-3">
                    <a href="https://wa.me/919501637239"
                       target="_blank"
                       class="btn btn-success fw-bold px-4 py-2">
                       <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp
                    </a>
                </div>
            </div>
        </div>

        {{-- Blood info --}}
        <div class="col-md-6">
            <div class="info-box">
                <h5 class="fw-bold mb-3 text-danger"><i class="fa-solid fa-droplet"></i> Blood Donation Info</h5>
                <p>• A healthy adult can donate blood every <strong>90 days</strong>.</p>
                <p>• Each donation can save up to <strong>3 lives</strong>.</p>
                <p>• Blood types needed the most: <strong>O-, O+, B+, A+</strong>.</p>
                <p>• Drink water, eat healthy, and rest well before donating.</p>
                <p class="text-success fw-bold">Donate blood. Save lives.</p>
            </div>
        </div>

    </div>

    {{-- Team Members --}}
    <div class="mt-5 text-center">
        <h4 class="fw-bold text-danger mb-4">Project Team</h4>

        <div class="row g-3 justify-content-center">
            <div class="col-md-3">
                <div class="team-card">
                    <i class="fa-solid fa-user text-danger fs-2"></i>
                    <h6 class="fw-bold mt-2">Md Shaon Sheikh</h6>
                    <p class="small text-muted">Project Developer</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="team-card">
                    <i class="fa-solid fa-user text-danger fs-2"></i>
                    <h6 class="fw-bold mt-2">Chittrojit Roy Pranto</h6>
                    <p class="small text-muted">Team Member</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="team-card">
                    <i class="fa-solid fa-user text-danger fs-2"></i>
                    <h6 class="fw-bold mt-2">Vishal Kumar</h6>
                    <p class="small text-muted">Team Member</p>
                </div>
            </div>
                        <div class="col-md-3">
                <div class="team-card">
                    <i class="fa-solid fa-user text-danger fs-2"></i>
                    <h6 class="fw-bold mt-2">Pema Dorji</h6>
                    <p class="small text-muted">Team Member</p>
                </div>
            </div>
                        <div class="col-md-3">
                <div class="team-card">
                    <i class="fa-solid fa-user text-danger fs-2"></i>
                    <h6 class="fw-bold mt-2">Sonam</h6>
                    <p class="small text-muted">Team Member</p>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
