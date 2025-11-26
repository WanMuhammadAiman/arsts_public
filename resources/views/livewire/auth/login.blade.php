<section>
    <div class="container-fluid">
        <div class="row min-vh-100">
            <!-- LEFT: Login Form -->
            <!-- LEFT: Login Form -->
            <div class="col-xl-6 col-lg-6 col-md-6 d-flex flex-column justify-content-between align-items-center">

                <!-- Login Card -->
                <div class="card shadow-lg border-0 w-75 my-auto">
                    <!-- Logo -->
                    <div class="card-header bg-transparent border-0 text-center pt-4 pb-0">
                        <a class="align-items-center d-inline-flex justify-content-center text-decoration-none mb-2"
                            href="{{ route('dashboard') }}">
                            <img src="{{ asset('assets/img/logo3.png') }}" alt="ARSTS Logo"
                                style="width: 50px; height: 32px;">
                            <span class="ms-2 fs-4">
                                <span class="ms-1 fw-bold fs-4 text-info text-gradient"
                                    style="letter-spacing: 0.5px;">ARSTS</span>
                            </span>
                        </a>
                    </div>

                    <!-- Main Form -->
                    <div class="card-body px-4 py-4">
                        @if (session('status'))
                            <div class="alert alert-success text-sm d-flex align-items-center gap-2 mb-3">
                                <i class="fas fa-check-circle text-success"></i>
                                {{ session('status') }}
                            </div>
                        @endif
                        <!-- Welcome Msg -->
                        <div class="my-3"></div>
                        <div class="mb-3 text-start">
                            <h4 class="fw-bold text-info text-gradient mb-1" style="font-size: 1.25rem;">
                                {{ __('Welcome Back') }}
                            </h4>
                            <p class="text-muted" style="font-size: 0.925rem;">{{ __('We’re glad to see you again!') }}
                            </p>
                        </div>

                        <!-- Form -->
                        <form wire:submit="login" method="POST">
                            <div class="mb-3">
                                <label for="email" class="form-label">{{ __('Email') }}</label>
                                <input wire:model.live="email" id="email" type="email"
                                    class="form-control @error('email') is-invalid @enderror" placeholder="Email"
                                    required>
                                @error('email')
                                    <div class="invalid-feedback d-block small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">{{ __('Password') }}</label>
                                <input wire:model.live="password" id="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror" placeholder="Password"
                                    required>
                                @error('password')
                                    <div class="invalid-feedback d-block small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn bg-gradient-info text-white fw-semibold mt-3">
                                    {{ __('Sign in') }}
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Footer Links -->
                    <div class="card-footer text-center pt-3 px-lg-2 px-1 border-top"
                        style="border-color: #dee2e6; border-width: 1px;">
                        <p class="text-sm mt-3 mb-1">
                            {{ __('Forgot your password?') }}
                            <a href="{{ route('password.request') }}"
                                class="text-info text-gradient font-weight-bold">Reset here</a>
                        </p>
                        <p class="text-sm mb-3">
                            {{ __('Don\'t have an account?') }}
                            <a href="{{ route('sign-up') }}" class="text-info text-gradient font-weight-bold">Sign
                                up</a>
                        </p>
                    </div>
                </div>

                <!-- Sticky Footer at bottom of left panel -->
                <div class="text-center mb-3">
                    <small class="text-muted">© 2025 <strong>ARSTS</strong> | All Rights Reserved</small>
                </div>
            </div>


            <!-- RIGHT: Background Image -->
            <div class="col-xl-6 col-lg-6 col-md-6 d-none d-md-block p-0 position-relative">
                <!-- Smooth gradient transition -->
                <div class="position-absolute start-0 top-0 h-100"
                    style="width: 140px;
            margin-left: -50px; /* Extend into left panel */
            backdrop-filter: blur(3px);
            z-index: 1;">
                </div>

                <div class="h-100 w-100"
                    style="background-image: url('../assets/img/loginDrop.png');
               background-size: cover;
               background-position: center;
               background-repeat: no-repeat;">
                </div>
            </div>
        </div>
    </div>

</section>
