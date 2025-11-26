@php
    $title = 'Browse Applications';
    $links = [['Browse Applications']];
@endphp

<x-layouts.app :title="$title" :links="$links">
    <div class="container py-4">
        <h4 class="text-xl font-semibold mb-4">Available Applications</h4>

        <div class="row">
            {{-- Card 1 --}}
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <img src="{{ asset('assets/img/wall5.png') }}"
                             class="img-fluid rounded mb-3" alt="Thumbnail">
                        <h5 class="card-title">Block Application</h5>
                        <p class="card-text text-muted small">
                            Organize blocks in a grid-based visual experience using simple controls.
                        </p>
                        <div class="d-flex justify-content-center gap-2">
                            <button class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-link me-1"></i> Link
                            </button>
                            <button class="btn btn-outline-success btn-sm">
                                <i class="fas fa-play me-1"></i> Run
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card 2 --}}
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <img src="{{ asset('assets/img/wall4.png') }}"
                             class="img-fluid rounded mb-3" alt="Thumbnail">
                        <h5 class="card-title">Scissor Implementation</h5>
                        <p class="card-text text-muted small">
                            Simulates a scissor interaction in 3D with WebXR and 360 features.
                        </p>
                        <div class="d-flex justify-content-center gap-2">
                            <button class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-link me-1"></i> Link
                            </button>
                            <button class="btn btn-outline-success btn-sm">
                                <i class="fas fa-play me-1"></i> Run
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- You can keep duplicating this pattern for more apps --}}
        </div>
    </div>
</x-layouts.app>
