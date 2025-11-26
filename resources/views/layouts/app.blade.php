<x-layouts.base>
    {{-- If the user is authenticated --}}
    @props(['title' => null, 'links' => [], 'showConfigurator' => true])
    @auth()
        @php
            $guestRoutes = ['sign-in', 'login', 'sign-up', 'static-sign-up'];
            $isGuestPage = in_array(request()->route()->getName(), $guestRoutes);
        @endphp

        {{-- If authenticated but on a guest-style route (like login/signup) --}}
        @if ($isGuestPage)
            @if (request()->route()->getName() === 'sign-up' || request()->route()->getName() === 'static-sign-up')
                @include('layouts.navbars.guest.sign-up')
                {{ $slot }}
                @include('layouts.footers.guest.with-socials')
            @else
                @include('layouts.navbars.guest.login')
                {{ $slot }}
                @include('layouts.footers.guest.description')
            @endif

            {{-- All other authenticated routes use full layout --}}
        @else
            @include('layouts.navbars.auth.sidebar')

            {{-- Conditionally switch nav-profile vs nav --}}
            @if (request()->route()->getName() === 'profile' || request()->route()->getName() === 'my-profile')
                <div class="main-content position-relative bg-gray-100">
                    @include('layouts.navbars.auth.nav-profile')
                    {{-- <div>
                        {{ $slot }}
                        @include('layouts.footers.auth.footer')
                    </div> --}}
                </div>
            @else
                @include('layouts.navbars.auth.nav', ['title' => $title, 'links' => $links])
                @if ($showConfigurator)
                    @include('components.plugins.fixed-plugin')
                @endif
                {{ $slot }}
                {{-- <main>
                    <div class="container-fluid">
                        <div class="row">
                            @include('layouts.footers.auth.footer')
                        </div>
                    </div>
                </main> --}}
                <!-- Global Modal Mount -->
                <div x-data="{ open: false }" x-show="open" x-transition
                    @open-modal.window="if ($event.detail.id === 'profileModal') open = true"
                    @close-modal.window="open = false" style="display: none;">
                    <div class="modal-backdrop fade show"></div>
                    <div class="modal d-block" tabindex="-1" role="dialog">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content rounded-3 overflow-hidden shadow position-relative">
                                <!-- X Close Button -->
                                <button class="btn-close position-absolute end-0 m-3" aria-label="Close"
                                    @click="$dispatch('close-modal')"></button>

                                @livewire('auth.profile-form')
                            </div>
                        </div>
                    </div>
                </div>
            @endif


        @endif


    @endauth

    {{-- If the user is a guest --}}
    @guest
        @php
            $guestRoutes = ['login', 'sign-up', 'static-sign-up', 'password.request', 'password.reset'];
        @endphp

        @if (!auth()->check() && in_array(request()->route()->getName(), $guestRoutes))
            <div class="d-flex flex-column min-vh-100">
                {{-- Navbar --}}
                @if (request()->route()->getName() === 'login')
                    @include('layouts.navbars.guest.login')
                @elseif (request()->route()->getName() === 'sign-up' || request()->route()->getName() === 'static-sign-up')
                    @include('layouts.navbars.guest.sign-up')
                @elseif (request()->route()->getName() === 'password.request' || request()->route()->getName() === 'password.reset')
                    @include('layouts.navbars.guest.login')
                @endif

                {{-- Page Content --}}
                <div class="flex-fill">
                    {{ $slot }}
                </div>

                {{-- Footer --}}
                <footer class="mt-auto">
                    @include('layouts.footers.guest.with-socials')
                </footer>
            </div>
        @endif
    @endguest
</x-layouts.base>
