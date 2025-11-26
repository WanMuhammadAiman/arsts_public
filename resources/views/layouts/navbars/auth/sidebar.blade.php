<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3"
    id="sidenav-main">
    <div class="sidenav-header">
        <a class="align-items-center d-flex m-0 navbar-brand text-wrap" href="{{ route('dashboard') }}">
            <img src="{{ asset('assets/img/logo3.png') }}" class="navbar-brand-img" alt="ARSTS Logo"
                style="width: 45px; height: 27px;">
            <span class="ms-2 fs-5">
                <span class="ms-1 fw-bold text-info text-gradient" style="font-size: 1.33rem; letter-spacing: 0.5px;">ARSTS</span>
            </span>
        </a>
    </div>
    <hr class="horizontal dark mt-0">

    <!-- Main navigation -->
    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main" style="overflow: hidden;">
        <ul class="navbar-nav">
            @if (auth()->user()->role === 'admin')
                <li class="nav-item">
                    <a class="nav-link {{ Route::currentRouteName() == 'user.index' ? 'active' : '' }}"
                        href="{{ route('user.index') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <svg width="12px" height="12px" viewBox="0 0 42 42" version="1.1"
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <title>user</title>
                                <g id="Basic-Elements" stroke="none" stroke-width="1" fill="none"
                                    fill-rule="evenodd">
                                    <g id="Rounded-Icons" transform="translate(-1869.000000, -293.000000)"
                                        fill="#FFFFFF" fill-rule="nonzero">
                                        <g id="Icons-with-opacity" transform="translate(1716.000000, 291.000000)">
                                            <g id="user" transform="translate(153.000000, 2.000000)">
                                                <path class="color-background"
                                                    d="M21,0 C9.4,0 0,9.4 0,21 C0,32.6 9.4,42 21,42 C32.6,42 42,32.6 42,21 C42,9.4 32.6,0 21,0 Z M21,6 C24.3,6 27,8.7 27,12 C27,15.3 24.3,18 21,18 C17.7,18 15,15.3 15,12 C15,8.7 17.7,6 21,6 Z M21,36 C16.2,36 12,33.6 12,30 C12,26.4 16.2,24 21,24 C25.8,24 30,26.4 30,30 C30,33.6 25.8,36 21,36 Z">
                                                </path>
                                            </g>
                                        </g>
                                    </g>
                                </g>
                            </svg>
                        </div>
                        <span class="nav-link-text ms-1">User Management</span>
                    </a>
                </li>
            @endif


            @if (in_array(auth()->user()->role, ['admin', 'student', 'lecturer']))
                <li class="nav-item">
                    <a class="nav-link {{ Route::currentRouteName() == 'course.index' ? 'active' : '' }}"
                        href="{{ route('course.index') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <svg width="12px" height="12px" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                                <title>course</title>
                                <g fill="#344767" fill-rule="nonzero">
                                    <path d="M4 6h32v4H4zM4 16h32v4H4zM4 26h20v4H4z" />
                                </g>
                            </svg>
                        </div>
                        <span class="nav-link-text ms-1">My Courses</span>
                    </a>
                </li>
            @endif
            @if (in_array(auth()->user()->role, ['student', 'lecturer']))
                <li class="nav-item">
                    <a class="nav-link {{ Route::currentRouteName() == 'my-course-apps' ? 'active' : '' }}"
                        href="{{ route('my-course-apps') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <svg width="12px" height="12px" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                                <title>apps</title>
                                <g fill="#344767" fill-rule="nonzero">
                                    <path d="M4 6h12v12H4zM24 6h12v12H24zM4 24h12v12H4zM24 24h12v12H24z" />
                                </g>
                            </svg>
                        </div>
                        <span class="nav-link-text ms-1">My Course Apps</span>
                    </a>
                </li>
            @endif
            @if (in_array(auth()->user()->role, ['admin', 'programmer']))
                <li class="nav-item">
                    <a class="nav-link {{ Route::currentRouteName() == 'application.index' ? 'active' : '' }}"
                        href="{{ route('application.index') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <svg width="12px" height="12px" viewBox="0 0 40 40" version="1.1"
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <title>settings</title>
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <g transform="translate(-2020.000000, -442.000000)" fill="#FFFFFF"
                                        fill-rule="nonzero">
                                        <g transform="translate(1716.000000, 291.000000)">
                                            <g transform="translate(304.000000, 151.000000)">
                                                <polygon class="color-background" opacity="0.596981957"
                                                    points="18.0883333 15.7316667 11.1783333 8.82166667 13.3333333 6.66666667 6.66666667 0 0 6.66666667 6.66666667 13.3333333 8.82166667 11.1783333 15.315 17.6716667">
                                                </polygon>
                                                <path class="color-background"
                                                    d="M31.5666667,23.2333333 C31.0516667,23.2933333 30.53,23.3333333 30,23.3333333 C29.4916667,23.3333333 28.9866667,23.3033333 28.48,23.245 L22.4116667,30.7433333 L29.9416667,38.2733333 C32.2683333,40.6 36.0683333,40.6 38.395,38.2733333 C40.7216667,35.9466667 40.7216667,32.1466667 38.395,29.82 L31.5666667,23.2333333 Z"
                                                    opacity="0.596981957"></path>
                                                <path class="color-background"
                                                    d="M33.785,11.285 L28.715,6.215 L34.0616667,0.868333333 C32.82,0.315 31.4483333,0 30,0 C24.4766667,0 20,4.47666667 20,10 C20,10.99 20.1483333,11.9433333 20.4166667,12.8466667 L2.435,27.3966667 C0.95,28.7083333 0.0633333333,30.595 0.00333333333,32.5733333 C-0.0583333333,34.5533333 0.71,36.4916667 2.11,37.89 C3.47,39.2516667 5.27833333,40 7.20166667,40 C9.26666667,40 11.2366667,39.1133333 12.6033333,37.565 L27.1533333,19.5833333 C28.0566667,19.8516667 29.01,20 30,20 C35.5233333,20 40,15.5233333 40,10 C40,8.55166667 39.685,7.18 39.1316667,5.93666667 L33.785,11.285 Z">
                                                </path>
                                            </g>
                                        </g>
                                    </g>
                                </g>
                            </svg>
                        </div>
                        <span class="nav-link-text ms-1">My Applications</span>
                    </a>
                </li>
            @endif
            @if (auth()->user()->role !== 'student')
                <li class="nav-item">
                    <a class="nav-link {{ Route::currentRouteName() == 'applications.browse' ? 'active' : '' }}"
                        href="{{ route('applications.browse') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <svg width="12px" height="12px" viewBox="0 0 40 44" version="1.1"
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <title>document</title>
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <g transform="translate(-1870.000000, -591.000000)" fill="#FFFFFF"
                                        fill-rule="nonzero">
                                        <g transform="translate(1716.000000, 291.000000)">
                                            <g transform="translate(154.000000, 300.000000)">
                                                <path class="color-background"
                                                    d="M40,40 L36.3636364,40 L36.3636364,3.63636364 L5.45454545,3.63636364 L5.45454545,0 L38.1818182,0 C39.1854545,0 40,0.814545455 40,1.81818182 L40,40 Z"
                                                    opacity="0.603585379"></path>
                                                <path class="color-background"
                                                    d="M30.9090909,7.27272727 L1.81818182,7.27272727 C0.814545455,7.27272727 0,8.08727273 0,9.09090909 L0,41.8181818 C0,42.8218182 0.814545455,43.6363636 1.81818182,43.6363636 L30.9090909,43.6363636 C31.9127273,43.6363636 32.7272727,42.8218182 32.7272727,41.8181818 L32.7272727,9.09090909 C32.7272727,8.08727273 31.9127273,7.27272727 30.9090909,7.27272727 Z M18.1818182,34.5454545 L7.27272727,34.5454545 L7.27272727,30.9090909 L18.1818182,30.9090909 L18.1818182,34.5454545 Z M25.4545455,27.2727273 L7.27272727,27.2727273 L7.27272727,23.6363636 L25.4545455,23.6363636 L25.4545455,27.2727273 Z M25.4545455,20 L7.27272727,20 L7.27272727,16.3636364 L25.4545455,16.3636364 L25.4545455,20 Z">
                                                </path>
                                            </g>
                                        </g>
                                    </g>
                                </g>
                            </svg>
                        </div>
                        <span class="nav-link-text ms-1">Browse Application</span>
                    </a>
                </li>
            @endif
        </ul>
    </div>
    @livewire('sidebar-profile')
    </div>
</aside>
