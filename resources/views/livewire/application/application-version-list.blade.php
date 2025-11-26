<div class="container px-4">
    <!-- Header Card -->
    <div class="card shadow-sm mb-4">
        <div
            class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
            @php
                $latest = $application->versions()->latest('created_at')->first();
                $latestThumb = $latest?->thumbnail_path;
            @endphp

            <!-- Left Section -->
            <div class="d-flex align-items-start">
                <img src="{{ $latestThumb ? Storage::url($latestThumb) : 'https://ui-avatars.com/api/?name=' . urlencode($application->name) . '&background=random' }}"
                    alt="Latest Version Thumbnail" class="me-3 rounded shadow-sm"
                    style="width: 120px; height: 120px; object-fit: cover;" />

                <div>
                    <!-- App Name -->
                    <h3 class="fw-bold mb-1">{{ $application->name }}</h3>



                    <!-- Description -->
                    <p class="text-muted mb-0">{{ $application->description }}</p>
                    <!-- Type Badge -->
                    @php
                        $type = strtoupper($application->versions()->first()?->type ?? 'UNKNOWN');
                    @endphp

                    @if ($type === 'WEBGL')
                        <span class="badge bg-primary text-uppercase mb-2">{{ $type }}</span>
                    @elseif ($type === '360VIDEO')
                        <span class="badge bg-warning text-dark text-uppercase mb-2">{{ $type }}</span>
                    @else
                        <span class="badge bg-secondary text-uppercase mb-2">{{ $type }}</span>
                    @endif

                    @if (auth()->user()->role === 'admin')
    <div >
        <div class="d-flex align-items-center gap-2 mb-1 text-muted small">
            <i class="fas fa-user"></i> {{ $application->creator->name ?? 'Unknown' }}
        </div>
        <div class="d-flex align-items-center gap-2 text-muted small">
            <i class="fas fa-envelope"></i> {{ $application->creator->email ?? '-' }}
        </div>
    </div>
@endif
                </div>
            </div>

            <!-- Right Section -->
            <div class="mt-3 mt-md-0">
                <button wire:click="uploadNewVersion" class="btn btn-primary">
                    <i class="fas fa-upload me-1"></i> Upload Version
                </button>
            </div>
        </div>
    </div>



    <!-- Version Cards -->
    <div class="row">
        @forelse ($versions as $ver)
            <div class="col-lg-3 col-md-6 mb-4" wire:key="version-{{ $ver->id }}">
                <div class="card h-100 border border-light shadow-sm">
                    <div class="card-body p-3 text-center">


                        <!-- Thumbnail -->
                        <img src="{{ Storage::url($ver->thumbnail_path) }}" alt="Version Thumbnail"
                            class="mb-3 w-100 rounded shadow-sm" style="height: 250px; object-fit: cover;" />

                        <!-- Version Title + Badge -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="fw-bold mb-0">Version {{ $ver->version }}</h5>
                            @if ($ver->is_latest)
                                <span class="badge bg-success">Latest</span>
                            @endif
                        </div>

                        <!-- Changelog -->
                        <div class="mb-3 text-start small text-muted">
                            @if ($ver->version === '1.0.0')
                                <span class="text-dark fw-semibold d-block mb-1">Initial Release</span>
                                <span class="text-muted">This is the first version uploaded.</span>
                            @else
                                <span class="text-dark fw-semibold d-block mb-1">What's New:</span>
                                <span>{{ $ver->changelog }}</span>
                            @endif
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                            @if ($ver->type === 'webgl' && $ver->webgl_path)
                                <a href="{{ Storage::url($ver->webgl_path) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-globe"></i> WebGL
                                </a>
                            @elseif ($ver->type === '360video' && $ver->video360_path)
                                <a href="{{ route('versions.preview360', $ver->id) }}" target="_blank"
                                    class="btn btn-sm btn-outline-warning">
                                    <i class="fas fa-vr-cardboard"></i> 360°
                                </a>
                            @endif

                            @if ($ver->version !== '1.0.0')
                                <button class="btn btn-sm btn-outline-secondary"
                                    wire:click="selectVersion({{ $ver->id }}, 'editVersion')">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-outline-danger"
                                    onclick="confirmDelete({{ $ver->id }})">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            @endif
                        </div>
                        <small class="text-muted d-block mb-2">
                            {{ $ver->created_at->format('d M Y · H:i') }}
                        </small>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <h5 class="text-muted">No versions uploaded yet.</h5>
            </div>
        @endforelse
    </div>

    <!-- Modal -->
    <div wire:ignore.self class="modal fade" id="version_modal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        {{ $action === 'editVersion' && $version_id ? 'Edit Version' : 'Upload New Version' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    @livewire(
                        'application.version-form',
                        [
                            'application' => $application,
                            'version_id' => $version_id,
                        ],
                        key($version_id ? 'edit-' . $version_id : 'upload-' . $iteration)
                    )
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            window.addEventListener('openVersionModal', () => {
                const modal = new bootstrap.Modal(document.getElementById('version_modal'));
                modal.show();
            });

            document.getElementById('version_modal').addEventListener('hidden.bs.modal', function() {
                Livewire.emit('resetVersionForm');
                @this.set('action', null);
                @this.set('version_id', null);
            });

            function confirmDelete(id) {
                Swal.fire({
                    html: `Delete this version permanently?`,
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, delete it!",
                    cancelButtonText: "Cancel",
                    customClass: {
                        confirmButton: "btn btn-danger",
                        cancelButton: 'btn btn-secondary'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        @this.call('deleteVersion', id);
                    }
                });
            }
        </script>
    @endpush
</div>
