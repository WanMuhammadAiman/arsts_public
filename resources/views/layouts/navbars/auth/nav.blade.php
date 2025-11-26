<main class="main-content mt-1 border-radius-lg">
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur"
        navbar-scroll="true">
        <div class="container-fluid py-1 px-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                    <li class="breadcrumb-item text-md">
                        <a class="opacity-5 text-dark" href="{{ route('dashboard') }}">Home</a>
                    </li>

                    @if (isset($links))
                        @foreach ($links as $key => $link)
                            @if (is_array($link) && isset($link[1]))
                                <li class="breadcrumb-item text-sm text-dark text-capitalize">
                                    <a class="text-dark" href="{{ $link[1] }}">{{ $link[0] }}</a>
                                </li>
                            @else
                                <li class="breadcrumb-item text-sm text-dark active text-capitalize"
                                    aria-current="page">
                                    <strong>{{ is_array($link) ? $link[0] : $link }}</strong>
                                </li>
                            @endif
                        @endforeach
                    @endif
                </ol>
            </nav>
            <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4 d-flex justify-content-end"
                id="navbar">


                <ul class="navbar-nav ms-auto align-items-center">

                    {{-- Notifications --}}
                    @if (auth()->user()->role === 'lecturer')
                        <li class="nav-item mx-2 d-flex align-items-center position-relative">
                            <a href="{{ route('notifications') }}"
                                class="nav-link text-body font-weight-bold px-2 d-flex align-items-center gap-1">
                                <i class="fa fa-bell me-1"></i> Notifications
                                @if ($unreadNotificationCount > 0)
                                    <span
                                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        {{ $unreadNotificationCount }}
                                    </span>
                                @endif
                            </a>
                        </li>

                        {{-- Divider --}}
                        <li class="nav-item d-none d-sm-inline px-2">
                            <span class="text-muted">|</span>
                        </li>
                    @endif

                    {{-- My Profile --}}
                    <li class="nav-item mx-2 d-flex align-items-center">
                        <a href="javascript:;" x-data @click="$dispatch('open-modal', { id: 'profileModal' })"
                            class="nav-link text-body font-weight-bold px-2 d-flex align-items-center gap-1">
                            <i class="fas fa-user-cog me-1"></i> My Profile
                        </a>
                    </li>

                    {{-- Divider --}}
                    <li class="nav-item d-none d-sm-inline px-2">
                        <span class="text-muted">|</span>
                    </li>

                    {{-- Logout --}}
                    <li class="nav-item d-flex align-items-center mx-2">
                        <a href="javascript:;" class="nav-link text-body font-weight-bold px-2">
                            <livewire:auth.logout />
                        </a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>
    <livewire:notification.notification-toast />
    <div id="toastNotification"
        class="toast align-items-center text-white bg-primary border-0 position-fixed bottom-0 end-0 m-4" role="alert"
        aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                You have new notification!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                aria-label="Close"></button>
        </div>
    </div>

    @push('scripts')
        <script>
            window.addEventListener('new-notification', () => {
                const toast = new bootstrap.Toast(document.getElementById('toastNotification'));
                toast.show();
            });
        </script>
    @endpush
