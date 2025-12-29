<div class="mb-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h5 class="mb-1 fw-bold text-dark">
                <i class="fas fa-key me-2 text-success"></i>{{ __('Update Password') }}
            </h5>
            <p class="text-muted mb-0">
                {{ __('Ensure your account is using a long, random password to stay secure.') }}
            </p>
        </div>
    </div>

    <!-- Update Password Form -->
    <form method="post" action="{{ route('password.update') }}" class="needs-validation" novalidate>
        @csrf
        @method('put')

        <div class="row g-4 mb-4">
            <!-- Current Password -->
            <div class="col-12">
                <label for="update_password_current_password" class="form-label fw-semibold">
                    <i class="fas fa-lock me-2 text-success"></i>{{ __('Current Password') }}
                </label>
                <input id="update_password_current_password" name="current_password" 
                       type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" 
                       autocomplete="current-password" required>
                @error('current_password', 'updatePassword')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- New Password -->
            <div class="col-md-6">
                <label for="update_password_password" class="form-label fw-semibold">
                    <i class="fas fa-lock-open me-2 text-success"></i>{{ __('New Password') }}
                </label>
                <input id="update_password_password" name="password" 
                       type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" 
                       autocomplete="new-password" required minlength="8">
                @error('password', 'updatePassword')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="col-md-6">
                <label for="update_password_password_confirmation" class="form-label fw-semibold">
                    <i class="fas fa-lock me-2 text-success"></i>{{ __('Confirm Password') }}
                </label>
                <input id="update_password_password_confirmation" name="password_confirmation" 
                       type="password" class="form-control" autocomplete="new-password" required>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-success px-4 py-2 fw-semibold">
                <i class="fas fa-save me-2"></i>{{ __('Save') }}
            </button>

            @if (session('status') === 'password-updated')
                <div class="alert alert-success border-0 py-2 px-3 mb-0 fade show" role="alert">
                    <i class="fas fa-check-circle me-1"></i>
                    <strong>{{ __('Saved.') }}</strong>
                </div>
            @endif

            <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary ms-auto">
                <i class="fas fa-times me-2"></i>Отмена
            </a>
        </div>
    </form>
</div>
