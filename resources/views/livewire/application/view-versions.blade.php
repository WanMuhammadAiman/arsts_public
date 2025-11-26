@php
    $latestVersion = $application->versions()->latest('created_at')->first();
    $latestThumb = $latestVersion?->thumbnail_path;
    $latestType = $latestVersion?->type;
@endphp
<div class="container px-4">
    <!-- Header Card -->
    <div class="card shadow-sm mb-4">
        <div class="card-body d-flex flex-column flex-lg-row justify-content-between align-items-lg-center p-4">
            <div class="d-flex align-items-center">
                @php
                    $latestThumb = $application->versions()->latest('created_at')->first()?->thumbnail_path;
                @endphp

                <img src="{{ Storage::url($latestThumb) }}" alt="Latest Version Thumbnail" class="me-3 shadow-sm"
                    style="width: 130px; height: 130px; object-fit: cover; border-radius: 10px;">

                <div>
                    <h2 class="fw-bold mb-1">{{ $application->name }}</h2>
                    <p class="text-muted mb-1">{{ $application->description }}</p>
                    <div class="d-flex align-items-center mb-1">
                        @if ($latestType === 'webgl')
                            <span class="badge bg-primary text-uppercase px-3 py-1">WebGL</span>
                        @elseif ($latestType === '360video')
                            <span class="badge bg-warning text-dark text-uppercase px-3 py-1">360° Video</span>
                        @else
                            <span class="badge bg-secondary text-uppercase me-2">Unknown</span>
                        @endif
                    </div>
                    @if ($application->creator)
                        <p class="text-muted small mb-0">
                            <i class="fas fa-user text-primary me-1"></i> {{ $application->creator->name }}
                            <br>
                            <i class="fas fa-envelope text-primary me-1"></i>
                            <a href="mailto:{{ $application->creator->email }}">{{ $application->creator->email }}</a>
                        </p>
                    @endif

                </div>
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
                        <img src="{{ $ver->thumbnail_path ? Storage::url($ver->thumbnail_path) : 'https://ui-avatars.com/api/?name=' . urlencode($application->name) . '&background=random' }}"
                            alt="Version Thumbnail" class="mb-3 w-100 rounded shadow-sm"
                            style="height: 250px; object-fit: cover;" />

                        <!-- Title -->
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
                                <span>This is the first version uploaded.</span>
                            @else
                                <span class="text-dark fw-semibold d-block mb-1">What's New:</span>
                                <span>{{ $ver->changelog }}</span>
                            @endif
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-center gap-2 flex-wrap mb-2">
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

                            @if (in_array(auth()->user()->role, ['lecturer', 'admin']))
                                <button wire:click="linkVersion({{ $ver->id }})"
                                    class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-link"></i> Link
                                </button>
                            @endif
                        </div>

                        @if (auth()->user()->role === 'admin' || $ver->linkedCourses->where('linked_by', auth()->id())->isNotEmpty())
                            <div class="border-top pt-2 mt-2 text-start">
                                <small class="fw-bold d-block mb-1">Linked To:</small>
                                <ul class="ps-3 mb-0">
                                    @foreach (auth()->user()->role === 'admin' ? $ver->linkedCourses : $ver->linkedCourses->where('linked_by', auth()->id()) as $link)
                                        <li class="d-flex justify-content-between align-items-center small">
                                            {{ $link->course->name }}
                                            @if (auth()->user()->role === 'admin' && $link->course->lecturer)
                                                <span class="text-muted fst-italic ms-2">[Lecturer:
                                                    {{ $link->course->lecturer->name }}]</span>
                                            @endif
                                            <button
                                                onclick="confirmUnlink({{ $ver->id }}, {{ $link->course_id }})"
                                                class="btn btn-sm btn-outline-danger btn-xs ms-2">
                                                <i class="fas fa-unlink"></i>
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif


                        <small class="text-muted d-block mt-2">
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

    <!-- LINK MODAL -->
    <div wire:ignore.self class="modal fade" id="link_modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">Link to Course</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if ($selectedVersion)
                        @livewire('application.link-application-version', ['version' => $selectedVersion], key($selectedVersion->id))
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        window.addEventListener('openLinkModal', () => {
            const modal = new bootstrap.Modal(document.getElementById('link_modal'));
            modal.show();
        });

        function confirmUnlink(versionId, courseId) {
            Swal.fire({
                title: "Unlink Version?",
                text: "Are you sure you want to unlink this version from this course?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, Unlink",
                cancelButtonText: "Cancel",
                customClass: {
                    confirmButton: "btn btn-danger",
                    cancelButton: "btn btn-secondary"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.call('unlinkVersion', versionId, courseId);
                }
            });
        }
    </script>
@endpush
@push('styles')
    <style>
        .version-card {
            min-height: 380px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
    </style>
@endpush
