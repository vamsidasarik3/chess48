@extends('layouts.user')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="main-card card bg-white p-4 mb-4">
            <h2 class="fw-bold mb-3">Dashboard</h2>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> You're logged in as a <strong>{{ Auth::user()->role }}</strong>!
            </div>
            
            <div class="row g-4 mt-2">
                <div class="col-md-4">
                    <div class="card border-0 bg-light p-3">
                        <h5>Quick Play</h5>
                        <p class="small text-muted">Join a random match instantly.</p>
                        <button class="btn btn-primary w-100">Play Now</button>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 bg-light p-3">
                        <h5>My Stats</h5>
                        <p class="small text-muted">View your performance history.</p>
                        <button class="btn btn-outline-primary w-100">View Stats</button>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 bg-light p-3">
                        <h5>Active Tournaments</h5>
                        <p class="small text-muted">Check out ongoing events.</p>
                        <button class="btn btn-outline-primary w-100">Browse</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="main-card card bg-white p-4">
            <h5 class="fw-bold mb-3">Recent Games</h5>
            <div class="table-responsive">
                <table class="table table-borderless align-middle">
                    <thead class="text-muted">
                        <tr>
                            <th>Opponent</th>
                            <th>Result</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><i class="fas fa-user-circle me-2"></i> Grandmaster_123</td>
                            <td><span class="badge bg-success">Win</span></td>
                            <td>May 10, 2026</td>
                            <td><button class="btn btn-sm btn-link">Analyze</button></td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-user-circle me-2"></i> ChessLover99</td>
                            <td><span class="badge bg-danger">Loss</span></td>
                            <td>May 08, 2026</td>
                            <td><button class="btn btn-sm btn-link">Analyze</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
