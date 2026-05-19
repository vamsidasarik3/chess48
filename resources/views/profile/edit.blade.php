@extends('layouts.user')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-8">
        <h2 class="fw-bold mb-4">Profile Settings</h2>

        <div class="card main-card mb-4">
            <div class="card-body p-4">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="card main-card mb-4">
            <div class="card-body p-4">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="card main-card border-danger">
            <div class="card-body p-4">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</div>
@endsection
