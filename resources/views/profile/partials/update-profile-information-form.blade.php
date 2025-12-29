<div class="mb-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h5 class="mb-1 fw-bold text-dark">
                <i class="fas fa-user me-2 text-primary"></i>{{ __('Profile Information') }}
            </h5>
            <p class="text-muted mb-0">{{ __("Update your account's profile information and email address.") }}</p>
        </div>
    </div>

    <!-- Send Verification Form -->
    <form id="send-verification" method="post" action="{{ route('verification.send') }}" class="d-none">
        @csrf
    </form>

    <!-- Update Profile Form -->
    <form method="post" action="{{ route('profile.update') }}" class="needs-validation" novalidate>
        @csrf
        @method('patch')

        <div class="row g-4 mb-4">
            <!-- Name -->
            <div class="col-md-6">
                <label for="name" class="form-label fw-semibold">{{ __('Name') }}</label>
                <input id="name" name="name" type="text" 
                       class="form-control @error('name') is-invalid @enderror" 
                       value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email -->
            <div class="col-md-6">
                <label for="email" class="form-label fw-semibold">{{ __('Email') }}</label>
                <input id="email" name="email" type="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       value="{{ old('email', $user->email) }}" required autocomplete="username">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Email Verification Notice -->
        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="alert alert-warning border-0 mb-4" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <span class="fw-semibold">{{ __('Your email address is unverified.') }}</span>
                
                <button form="send-verification" class="btn btn-outline-warning btn-sm ms-3">
                    <i class="fas fa-paper-plane me-1"></i>{{ __('Re-send verification email') }}
                </button>

                @if (session('status') === 'verification-link-sent')
                    <div class="alert alert-success border-0 mt-2 mb-0" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ __('A new verification link has been sent to your email address.') }}
                    </div>
                @endif
            </div>
        @endif

        <!-- Submit Buttons -->
        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">
                <i class="fas fa-save me-2"></i>{{ __('Save') }}
            </button>

            @if (session('status') === 'profile-updated')
                <div class="alert alert-success border-0 py-2 px-3 mb-0 fade show" role="alert">
                    <i class="fas fa-check-circle me-1"></i>
                    <strong>{{ __('Saved.') }}</strong>
                </div>
            @endif

            <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary ms-auto">
                <i class="fas fa-times me-1"></i>Отмена
            </a>
        </div>
    </form>
</div>
