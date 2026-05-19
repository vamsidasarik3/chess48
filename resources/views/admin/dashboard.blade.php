@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="fw-bold">Dashboard</h2>
            <p class="text-muted">Welcome back, {{ Auth::user()->name }}! Here's what's happening today.</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <h2 class="display-4 fw-bold">{{ $totalUsers }}</h2>
                    <i class="fas fa-users fa-3x position-absolute top-50 end-0 translate-middle-y me-3 opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Active Users</h5>
                    <h2 class="display-4 fw-bold">{{ $activeUsers }}</h2>
                    <i class="fas fa-user-check fa-3x position-absolute top-50 end-0 translate-middle-y me-3 opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Admin Users</h5>
                    <h2 class="display-4 fw-bold">{{ $adminUsers }}</h2>
                    <i class="fas fa-user-shield fa-3x position-absolute top-50 end-0 translate-middle-y me-3 opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Recently Registered Users</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Registered At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($latestUsers as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td><span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'secondary' }}">{{ ucfirst($user->role) }}</span></td>
                                    <td><span class="badge bg-{{ $user->status ? 'success' : 'warning' }}">{{ $user->status ? 'Active' : 'Inactive' }}</span></td>
                                    <td>{{ $user->created_at->format('M d, Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
