@extends('layouts.layout')

@section('title', 'Вход в аккаунт')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5 col-xl-4">
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
            <div class="card-header bg-primary text-white text-center py-4">
                <i class="fas fa-sign-in-alt fa-3x mb-3 opacity-75"></i>
                <h3 class="mb-0 fw-bold">Вход в аккаунт</h3>
                <p class="mb-0 opacity-75 mt-2">Добро пожаловать обратно!</p>
            </div>
            
            <!-- Session Status -->
            @if (session('status'))
                <div class="alert alert-success border-0 alert-dismissible fade show mx-4 mt-4" role="alert">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card-body p-4 p-md-5">
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email Address -->
                    <div class="mb-4">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope me-2 text-primary"></i>{{ __('Email') }}
                        </label>
                        <input id="email" class="form-control form-control-lg @error('email') is-invalid @enderror" 
                               type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock me-2 text-primary"></i>{{ __('Password') }}
                        </label>
                        <input id="password" class="form-control form-control-lg @error('password') is-invalid @enderror"
                               type="password" name="password" required autocomplete="current-password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="mb-4">
                        <div class="form-check">
                            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                            <label for="remember_me" class="form-check-label">
                                {{ __('Remember me') }}
                            </label>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg py-2 fw-bold">
                            <i class="fas fa-sign-in-alt me-2"></i>{{ __('Log in') }}
                        </button>
                    </div>

                    @if (Route::has('password.request'))
                        <div class="text-center mt-4 pt-3 border-top">
                            <a href="{{ route('password.request') }}" class="text-decoration-none text-primary fw-semibold">
                                <i class="fas fa-question-circle me-1"></i>{{ __('Forgot your password?') }}
                            </a>
                        </div>
                    @endif
                </form>
            </div>

            <div class="card-footer bg-light text-center py-3">
                <p class="mb-0 text-muted">
                    Нет аккаунта? 
                    <a href="{{ route('register') }}" class="text-primary fw-semibold text-decoration-none">
                        Зарегистрироваться
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
