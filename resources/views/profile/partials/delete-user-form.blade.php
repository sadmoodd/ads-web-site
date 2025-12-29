<div class="mb-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h5 class="mb-1 fw-bold text-danger">
                <i class="fas fa-user-times me-2"></i>{{ __('Delete Account') }}
            </h5>
            <p class="text-muted mb-0">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
            </p>
        </div>
    </div>

    <!-- Delete Button (Modal Trigger) -->
    <button type="button" class="btn btn-outline-danger px-4 py-2 fw-semibold" 
            data-bs-toggle="modal" data-bs-target="#confirmDeleteModal">
        <i class="fas fa-trash me-2"></i>{{ __('Delete Account') }}
    </button>

    <!-- Bootstrap 5 Modal -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-danger text-white border-0">
                    <h5 class="modal-title fw-bold mb-0" id="confirmDeleteModalLabel">
                        <i class="fas fa-exclamation-triangle me-2"></i>{{ __('Are you sure?') }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <form method="post" action="{{ route('profile.destroy') }}" class="needs-validation" novalidate>
                    @csrf
                    @method('delete')
                    
                    <div class="modal-body py-4">
                        <h6 class="fw-bold text-danger mb-3">
                            {{ __('Are you sure you want to delete your account?') }}
                        </h6>
                        
                        <p class="text-muted mb-4">
                            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                        </p>
                        
                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold text-danger">
                                <i class="fas fa-lock me-2"></i>{{ __('Password') }}
                            </label>
                            <input id="password" name="password" type="password" 
                                   class="form-control @error('password', 'userDeletion') is-invalid @enderror" 
                                   placeholder="{{ __('Enter your password') }}" required autocomplete="current-password">
                            @error('password', 'userDeletion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="modal-footer border-0 bg-light px-4 py-3">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>{{ __('Cancel') }}
                        </button>
                        <button type="submit" class="btn btn-danger fw-semibold">
                            <i class="fas fa-trash me-1"></i>{{ __('Delete Account') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
