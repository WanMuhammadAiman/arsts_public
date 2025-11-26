<section class="min-vh-100 d-flex flex-column justify-content-between">

    <!-- Hero Section -->
    <div class="page-header section-height-50 pt-5 pb-11 m-3 border-radius-lg"
        style="background-image: url('../assets/img/loginDrop.png'); background-size: cover; background-position: center;">
        <span class="mask bg-gradient-dark opacity-6"></span>
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-6">
                    <h1 class="text-white mb-2 mt-5 fw-bold">{{ __('Sign Up') }}</h1>
                    <p class="text-white text-sm">{{ __('Step in, discover and supercharge your learning experience.') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sign Up Card -->
    <div class="container">
        <div class="row mt-lg-n10 mt-md-n11 mt-n10 justify-content-center">
            <div class="col-xl-4 col-lg-5 col-md-7">
                <div class="card shadow-lg border-0">

                    <!-- Logo + System Name (horizontal layout) -->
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

                    <div class="card-body px-4 pt-3 pb-4">
                        <div class="my-2"></div>
                        <div class="mb-3 text-start px-1">
                            <p class="text-muted small mb-0">{{ __('Fill in your details to get started.') }}</p>
                        </div>
                        <form wire:submit="register" method="POST">
                            <!-- Full Name -->
                            <div class="mb-3">
                                <input wire:model.live="name" type="text"
                                    class="form-control @error('name') is-invalid @enderror" placeholder="Full Name"
                                    required>
                                @error('name')
                                    <div class="invalid-feedback d-block small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <input wire:model.live="email" type="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="Email Address" required>
                                @error('email')
                                    <div class="invalid-feedback d-block small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <input wire:model.live="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Create Password" required>
                                @error('password')
                                    <div class="invalid-feedback d-block small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Role -->
                            <div class="mb-3">
                                <select wire:model.live="role" class="form-select @error('role') is-invalid @enderror"
                                    required>
                                    <option value="" disabled selected>Choose Role</option>
                                    <option value="student">Student</option>
                                    <option value="lecturer">Lecturer</option>
                                    <option value="programmer">Programmer</option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback d-block small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Terms -->
                            <div class="form-check text-start mb-3">
                                <input class="form-check-input" type="checkbox" wire:model.live="terms"
                                    id="termsCheckbox">
                                <label class="form-check-label text-sm" for="termsCheckbox">
                                    {{ __('I agree to the') }}
                                    <a href="javascript:;"
                                        class="text-dark fw-bold">{{ __('Terms and Conditions') }}</a>
                                </label>
                                @error('terms')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Submit -->
                            <div class="d-grid">
                                <button type="submit" class="btn bg-gradient-info text-white fw-semibold">
                                    {{ __('Sign up') }}
                                </button>
                            </div>

                            <!-- Already have account -->
                            <p class="text-sm text-center mt-3 mb-0">
                                {{ __('Already have an account?') }}
                                <a href="{{ route('login') }}"
                                    class="text-info text-gradient font-weight-bold">{{ __('Sign in') }}</a>
                            </p>
                        </form>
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
