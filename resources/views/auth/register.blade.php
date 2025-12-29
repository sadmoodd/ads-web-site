@extends('layouts.layout')

@section('title', 'Регистрация')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5 col-xl-4">
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
            <div class="card-header bg-success text-white text-center py-4">
                <i class="fas fa-user-plus fa-3x mb-3 opacity-75"></i>
                <h3 class="mb-0 fw-bold">Регистрация</h3>
                <p class="mb-0 opacity-75 mt-2">Создайте аккаунт за 30 секунд</p>
            </div>
            
            <div class="card-body p-4 p-md-5">
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Name -->
                    <div class="mb-4">
                        <label for="name" class="form-label">
                            <i class="fas fa-user me-2 text-success"></i>{{ __('Name') }}
                        </label>
                        <input id="name" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                               type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email Address -->
                    <div class="mb-4">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope me-2 text-success"></i>{{ __('Email') }}
                        </label>
                        <input id="email" class="form-control form-control-lg @error('email') is-invalid @enderror" 
                               type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock me-2 text-success"></i>{{ __('Password') }}
                        </label>
                        <input id="password" class="form-control form-control-lg @error('password') is-invalid @enderror"
                               type="password" name="password" required autocomplete="new-password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">
                            <i class="fas fa-lock me-2 text-success"></i>{{ __('Confirm Password') }}
                        </label>
                        <input id="password_confirmation" class="form-control form-control-lg"
                               type="password" name="password_confirmation" required autocomplete="new-password">
                        @error('password_confirmation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success btn-lg py-2 fw-bold">
                            <i class="fas fa-user-plus me-2"></i>{{ __('Register') }}
                        </button>
                    </div>

                    <div class="text-center mt-4 pt-3 border-top">
                        <p class="mb-0 text-muted">
                            Уже есть аккаунт? 
                            <a href="{{ route('login') }}" class="text-success fw-semibold text-decoration-none">
                                Войти в аккаунт
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
