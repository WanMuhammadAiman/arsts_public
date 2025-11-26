<div>
    <div>
        <!-- Header Section -->
        <div class="container px-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body d-flex flex-column flex-lg-row justify-content-between align-items-lg-center p-4">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-search text-primary fs-3"></i>
                        </div>
                        <div>
                            <h1 class="fw-bold text-dark mb-1">Browse Applications</h1>
                            <p class="text-muted mb-0">Search and preview WebGL or 360° apps to use in your course.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-2 mb-3">
                <div class="col-md-9">
                    <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm"
                        placeholder="Search applications...">
                </div>
                <div class="col-md-3">
                    <select wire:model.live="typeFilter" class="form-select form-select-sm">
                        <option value="">All Types</option>
                        <option value="webgl">WebGL</option>
                        <option value="360video">360° Video</option>
                    </select>
                </div>
            </div>

            <!-- Applications List -->
            <div class="row">
                @forelse ($applications as $application)
                    @php
                        $latestVersion = $application->versions->first();
                        $hasWebgl = $latestVersion && $latestVersion->webgl_path;
                    @endphp
                    <div class="col-lg-3 col-md-6 mb-4" wire:key="browse-app-{{ $application->id }}">
                        <!-- Card as Clickable Div -->
                        <div onclick="window.location='{{ route('application.versions.view', $application->id) }}'"
                            class="text-decoration-none text-dark h-100 d-block card h-100 shadow-sm position-relative hover-shadow"
                            style="cursor: pointer;">

                            <!-- Preview Button -->
                            @if ($latestVersion)
                                @if ($latestVersion->type === 'webgl' && $latestVersion->webgl_path)
                                    <a href="{{ Storage::url($latestVersion->webgl_path) }}" target="_blank"
                                        class="position-absolute top-0 end-0 m-2 btn btn-sm btn-outline-light bg-dark bg-opacity-50 shadow-sm"
                                        title="Preview WebGL" onclick="event.stopPropagation();">
                                        <i class="fas fa-play"></i>
                                    </a>
                                @elseif ($latestVersion->type === '360video' && $latestVersion->video360_path)
                                    <a href="{{ route('applications.preview', $application->id) }}" target="_blank"
                                        class="position-absolute top-0 end-0 m-2 btn btn-sm btn-outline-light bg-dark bg-opacity-50 shadow-sm"
                                        title="Preview 360 Video" onclick="event.stopPropagation();">
                                        <i class="fas fa-vr-cardboard"></i>
                                    </a>
                                @endif
                            @endif

                            <!-- Card Body -->
                            <div class="card-body text-center">
                                <img src="{{ $latestVersion && $latestVersion->thumbnail_path
                                    ? Storage::url($latestVersion->thumbnail_path)
                                    : 'https://ui-avatars.com/api/?name=' . urlencode($application->name) . '&background=random' }}"
                                    alt="Thumbnail" class="mb-3 shadow-sm rounded"
                                    style="width: 100%; height: 220px; object-fit: cover;">

                                <h5 class="fw-semibold text-dark mb-1">{{ Str::limit($application->name, 30) }}</h5>

                                <p class="text-muted small mb-2" style="min-height: 40px;">
                                    {{ Str::limit($application->description, 60) }}
                                </p>

                                @if ($latestVersion)
                                    <div class="small mt-1 text-secondary">
                                        @if ($latestVersion->type === 'webgl')
                                            <span class="badge bg-primary text-uppercase mb-1">WebGL</span>
                                        @elseif ($latestVersion->type === '360video')
                                            <span class="badge bg-warning text-dark text-uppercase mb-1">360°
                                                Video</span>
                                        @endif
                                        <span class="d-block">
                                            <i class="fas fa-user me-1 text-primary"></i>
                                            {{ $latestVersion->programmer_name }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <h4>No Applications Available</h4>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('styles')
    <style>
        .disabled-link {
            pointer-events: none;
            opacity: 0.6;
            cursor: not-allowed;
        }

        .hover-shadow:hover {
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.3);
            transition: box-shadow 0.3s ease-in-out;
        }
    </style>
@endpush
