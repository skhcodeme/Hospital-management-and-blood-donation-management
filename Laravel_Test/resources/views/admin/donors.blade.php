@extends('layouts.app')

@push('styles')
<style>
.page-box {
    background:#fff;
    padding:22px;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
}
.table th {
    background:#c40000;
    color:#fff;
}
.action-btn {
    padding:3px 8px;
    border-radius:6px;
    font-size:12px;
    font-weight:600;
}
.btn-view { background:#0d6efd;color:#fff; }
.btn-block { background:#dc3545;color:#fff; }
.btn-delete { background:#000;color:#fff; }
</style>
@endpush

@section('content')
<div class="container">

    <div class="page-box mb-3">
        <h4 class="fw-bold text-danger mb-2">Donor Management</h4>
        <p class="text-muted">View and manage registered donors</p>
    </div>

    <div class="page-box">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Blood Group</th>
                    <th>City</th>
                    <th>Phone</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>

                @foreach($donors as $i => $d)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $d->name }}</td>
                    <td><span class="badge bg-danger">{{ $d->blood_group }}</span></td>
                    <td>{{ $d->city }}</td>
                    <td>{{ $d->phone }}</td>
                    <td>{{ $d->created_at->format('d M, Y') }}</td>
                    <td>
                        <a href="#" class="action-btn btn-view"><i class="fa fa-eye"></i></a>
                        <a href="{{ url('/admin/donors/block/'.$d->id) }}" class="action-btn btn-block"><i class="fa fa-ban"></i></a>
                        <a href="{{ url('/admin/donors/delete/'.$d->id) }}" class="action-btn btn-delete"><i class="fa fa-trash"></i></a>
                    </td>
                </tr>
                @endforeach

            </tbody>
        </table>
    </div>

</div>
@endsection
