@extends('layouts.layout')

@section('title', 'Профиль')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-user-circle fa-4x text-primary"></i>
                </div>
                <div class="flex-grow-1 ms-4">
                    <h1 class="h2 mb-1 fw-bold text-dark">{{ __('Profile') }}</h1>
                    <p class="text-muted mb-0">{{ Auth::user()->email }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Update Profile Information -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-light border-0 py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="fas fa-user-edit me-2 text-primary"></i>Информация профиля
                    </h5>
                </div>
                <div class="card-body p-4">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>
        </div>

        <!-- Update Password -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-light border-0 py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="fas fa-lock me-2 text-success"></i>Смена пароля
                    </h5>
                </div>
                <div class="card-body p-4">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Account -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm border-0 bg-danger bg-opacity-10">
                <div class="card-header bg-danger bg-opacity-25 border-0 py-3">
                    <h5 class="mb-0 text-danger fw-semibold">
                        <i class="fas fa-user-times me-2"></i>Удалить аккаунт
                    </h5>
                </div>
                <div class="card-body p-4">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
