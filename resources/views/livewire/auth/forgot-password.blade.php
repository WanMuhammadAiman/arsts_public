<section class="min-vh-100 d-flex flex-column justify-content-between">

    <!-- Hero Section -->
    <div class="page-header section-height-50 pt-5 pb-11 m-3 border-radius-lg"
        style="background-image: url('../assets/img/loginDrop.png'); background-size: cover; background-position: center;">
        <span class="mask bg-gradient-dark opacity-6"></span>
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-6">
                    <h1 class="text-white mb-2 mt-5 fw-bold">{{ __('Reset Password') }}</h1>
                    <p class="text-white text-sm">{{ __('No worries. We’ll help you recover your account.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Reset Password Card -->
    <div class="container">
        <div class="row mt-lg-n10 mt-md-n11 mt-n10 justify-content-center">
            <div class="col-xl-4 col-lg-5 col-md-7">
                <div class="card shadow-lg border-0">

                    <!-- Logo + System Name -->
                    <div class="card-header bg-transparent border-0 text-center pt-4 pb-1">
                        <a class="align-items-center d-inline-flex justify-content-center text-decoration-none"
                            href="{{ route('dashboard') }}">
                            <img src="{{ asset('assets/img/logo3.png') }}" alt="ARSTS Logo"
                                style="width: 50px; height: 32px;">
                             <span class="ms-2 fs-4">
                                <span class="ms-1 fw-bold fs-4 text-info text-gradient"
                                    style="letter-spacing: 0.5px;">ARSTS</span>
                            </span>
                        </a>
                    </div>

                    <!-- Form -->
                    <div class="card-body px-4 pt-3 pb-4">
                        <div class="my-2"></div>
                        <div class="mb-3 text-start px-1">
                            <p class="text-muted small mb-0">
                                {{ __('Enter your email and we’ll send you a reset link.') }}</p>
                        </div>

                        <form wire:submit.prevent="sendResetLink">
                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">{{ __('Email Address') }}</label>
                                <input wire:model="email" id="email" type="email"
                                    class="form-control @error('email') is-invalid @enderror" placeholder="Email"
                                    required>
                                @error('email')
                                    <div class="invalid-feedback d-block small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Submit -->
                            <div class="d-grid">
                                <button type="submit" class="btn bg-gradient-info text-white fw-semibold mt-3"
                                    wire:loading.attr="disabled" wire:target="sendResetLink">
                                    <span wire:loading.remove wire:target="sendResetLink">
                                        {{ __('Recover Password') }}
                                    </span>
                                    <span wire:loading wire:target="sendResetLink">
                                        <i class="fas fa-spinner fa-spin me-1"></i> Sending...
                                    </span>
                                </button>
                            </div>

                            <!-- Success Message -->
                            @if (session('status'))
                                <div class="alert alert-success mt-3 text-sm d-flex align-items-center gap-2">
                                    <i class="fas fa-check-circle text-success"></i>
                                    {{ session('status') }}
                                </div>
                            @endif
                        </form>

                        <!-- Back to Login -->
                        <p class="text-sm text-center mt-3 mb-0">
                            {{ __('Remember your password?') }}
                            <a href="{{ route('login') }}"
                                class="text-info text-gradient font-weight-bold">{{ __('Sign in') }}</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center mt-5 mb-3">
        <small class="text-muted">© 2025 <strong>ARSTS</strong> | All Rights Reserved</small>
    </footer>
</section>
