@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="fw-bold">User Details</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Back</a>
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary"><i class="fas fa-edit me-1"></i> Edit User</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 text-center mb-4 mb-md-0">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 150px; height: 150px;">
                        <i class="fas fa-user fa-5x text-secondary"></i>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Full Name:</div>
                        <div class="col-sm-8 fw-bold">{{ $user->name }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Email Address:</div>
                        <div class="col-sm-8">{{ $user->email }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Email Status:</div>
                        <div class="col-sm-8">
                            @if($user->email_verified_at)
                                <span class="badge bg-success">Verified at {{ $user->email_verified_at->format('M d, Y') }}</span>
                            @else
                                <span class="badge bg-warning text-dark">Unverified</span>
                            @endif
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Role:</div>
                        <div class="col-sm-8"><span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'secondary' }}">{{ ucfirst($user->role) }}</span></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Status:</div>
                        <div class="col-sm-8"><span class="badge bg-{{ $user->status ? 'success' : 'warning' }}">{{ $user->status ? 'Active' : 'Inactive' }}</span></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Registration Date:</div>
                        <div class="col-sm-8">{{ $user->created_at->format('F d, Y H:i:s') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
