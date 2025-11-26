<div class="container px-4">
    <!-- Header Section -->
    <div class="card shadow-sm mb-4">
        <div class="card-body d-flex flex-column flex-lg-row justify-content-between align-items-lg-center p-4">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <i class="fas fa-globe text-primary fs-3"></i>
                </div>
                <div>
                    <h1 class="fw-bold text-dark mb-1">My Course Apps</h1>
                    <p class="text-muted mb-0">All applications linked to your courses.</p>
                </div>
            </div>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="alert alert-success position-relative" role="alert" style="padding-right: 40px;">
            {{ session('message') }}
            <span onclick="this.parentElement.style.display='none';"
                style="position: absolute; top: 50%; transform: translateY(-50%); right: 15px; cursor: pointer; font-size: 20px; font-weight: bold; color: #000;">×</span>
        </div>
    @endif

    <!-- Filter Section -->
    <div class="row mb-4">
        <div class="col-md-6 col-lg-6 mb-2 mb-md-0">
            <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm"
                placeholder="Search apps by name, description, or course...">
        </div>
        <div class="col-md-3 col-lg-3 mb-2 mb-md-0">
            <select wire:model.live="selectedCourse" class="form-select form-select-sm">
                <option value="">All Courses</option>
                @foreach ($coursesForFilter as $course)
                    <option value="{{ $course->id }}">{{ $course->code }} - {{ Str::limit($course->name, 25) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 col-lg-3">
            <select wire:model.live="typeFilter" class="form-select form-select-sm">
                <option value="">All Types</option>
                <option value="webgl">WebGL</option>
                <option value="360video">360° Video</option>
            </select>
        </div>
    </div>


    <!-- Application Cards -->
    <div class="row">
        @forelse ($linkedVersions as $link)
            @php
                $version = $link->applicationVersion;
                $app = $version->application;
                $thumbnail = $version->thumbnail_path
                    ? Storage::url($version->thumbnail_path)
                    : 'https://ui-avatars.com/api/?name=' . urlencode($app->name) . '&background=random';
                $previewUrl =
                    $version->type === 'webgl' && $version->webgl_path
                        ? Storage::url($version->webgl_path)
                        : ($version->type === '360video' && $version->video360_path
                            ? route('versions.preview360', $version->id)
                            : null);
            @endphp

            <div class="col-lg-3 col-md-6 mb-4" wire:key="linked-app-{{ $link->id }}">
                <div class="card h-100 shadow-sm position-relative hover-shadow">
                    <div class="position-absolute top-0 end-0 m-2 small fw-semibold px-2 py-1 rounded"
                        style="background-color: rgba(255, 255, 255, 0.95); color: #333; font-size: 0.7rem; box-shadow: 0 0 3px rgba(0,0,0,0.1);">
                        v{{ $version->version }}
                    </div>

                    @if ($previewUrl)
                        <a href="{{ $previewUrl }}" target="_blank" class="text-decoration-none text-dark">
                            <div class="card-body text-center">
                                <img src="{{ $thumbnail }}" alt="Thumbnail"
                                    style="width: 100%; height: 250px; object-fit: cover; border-radius: 8px;"
                                    class="mb-3 shadow-sm">

                                <h5 class="card-title mb-1">{{ $app->name }}</h5>
                                <p class="text-muted small mb-2">{{ Str::limit($app->description, 60) }}</p>

                                <span class="badge bg-gradient-dark text-uppercase mb-1">
                                    {{ $link->course->code ?? '' }} {{ $link->course->name }}
                                </span>

                                <div class="mt-1">
                                    @if ($version->type === 'webgl')
                                        <span class="badge bg-primary text-uppercase">WebGL</span>
                                    @elseif ($version->type === '360video')
                                        <span class="badge bg-warning text-dark text-uppercase">360° Video</span>
                                    @else
                                        <span class="badge bg-secondary text-uppercase">Unknown</span>
                                    @endif
                                </div>

                                @if ($version->programmer_name)
                                    <div class="mt-2">
                                        <small class="text-muted d-flex align-items-center justify-content-center"
                                            style="font-size: 1.0rem;">
                                            <i class="fas fa-user me-1 text-primary" style="font-size: 0.8rem;"></i>
                                            {{ $version->programmer_name }}
                                        </small>
                                    </div>
                                @endif
                            </div>
                        </a>
                    @endif

                    @if ($link->linked_by === Auth::id())
                        <div class="border-top pt-2 d-flex justify-content-center">
                            <button onclick="confirmUnlink({{ $version->id }})"
                                class="btn btn-xs btn-outline-danger rounded-pill px-3 py-1"
                                style="font-size: 0.75rem;">
                                <i class="fas fa-unlink me-1"></i> Unlink
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted mt-4">
                No applications linked to your courses.
            </div>
        @endforelse
    </div>
</div>

@push('scripts')
    <script>
        function confirmUnlink(versionId) {
            Swal.fire({
                title: "Unlink Version?",
                text: "Are you sure you want to unlink this version from the course?",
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
                    @this.call('unlink', versionId);
                }
            });
        }
    </script>
@endpush

@push('styles')
    <style>
        .hover-shadow:hover {
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.3);
            transition: box-shadow 0.3s ease-in-out;
        }

        .card .btn-xs {
            font-size: 0.75rem;
            padding: 0.25rem 0.75rem;
        }
    </style>
@endpush
