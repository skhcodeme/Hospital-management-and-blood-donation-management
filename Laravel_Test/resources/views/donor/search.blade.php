@extends('layouts.app')

@push('styles')
<style>
.search-box {
    max-width: 600px;
    margin: 40px auto;
    background:#fff;
    padding:25px;
    border-radius:10px;
    box-shadow:0 6px 15px rgba(0,0,0,.08);
    border-top:4px solid #c40000;
}
</style>
@endpush

@section('content')

<div class="search-box">
    <h4 class="text-center mb-3" style="color:#c40000;font-weight:700;">Search Blood Donor</h4>

    <form method="POST" action="{{ url('/search-donor') }}">
        @csrf

        <div class="mb-3">
            <label class="fw-semibold">City / Area</label>
            <input type="text" name="city" class="form-control" placeholder="Enter city or area" required>
        </div>

        <div class="mb-3">
            <label class="fw-semibold">Blood Group</label>
            <select name="blood_group" class="form-select" required>
                <option value="" disabled selected>Select blood group</option>
                <option>A+</option><option>A-</option>
                <option>B+</option><option>B-</option>
                <option>O+</option><option>O-</option>
                <option>AB+</option><option>AB-</option>
            </select>
        </div>

        <button class="btn btn-danger w-100 mb-2">
            <i class="fa-solid fa-magnifying-glass me-2"></i> Search Donor
        </button>

        <div class="alert alert-info p-2 text-center small">
            <i class="fa-solid fa-circle-info"></i> Enter your city and select a blood group to find available donors near you.
        </div>

    </form>
</div>

{{-- Show results only when donors variable exists --}}
@if(isset($donors))
<div class="mt-4">
    @if($donors->count() > 0)
        <h5 class="fw-bold mb-3">Available Donors:</h5>
        <table class="table table-bordered">
            <thead class="table-danger">
                <tr>
                    <th>Name</th>
                    <th>Blood Group</th>
                    <th>City</th>
                    <th>Phone</th>
                </tr>
            </thead>
            <tbody>
                @foreach($donors as $donor)
                <tr>
                    <td>{{ $donor->name }}</td>
                    <td>{{ $donor->blood_group }}</td>
                    <td>{{ $donor->city }}</td>
                    <td>{{ $donor->phone }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-warning">No donors found!</div>
    @endif
</div>
@endif

@endsection
