<div>
    <div>
        @if (session()->has('message'))
            <div class="alert alert-success position-relative" role="alert" style="padding-right: 40px;">
                {{ session('message') }}
                <span onclick="this.parentElement.style.display='none';"
                    style="position: absolute; top: 50%; transform: translateY(-50%); right: 15px; cursor: pointer; font-size: 20px; font-weight: bold; color: #000;">×</span>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="alert alert-danger position-relative" role="alert" style="padding-right: 40px;">
                {{ session('error') }}
                <span onclick="this.parentElement.style.display='none';"
                    style="position: absolute; top: 50%; transform: translateY(-50%); right: 15px; cursor: pointer; font-size: 20px; font-weight: bold; color: #000;">×</span>
            </div>
        @endif

        <!-- Header Section -->
        <div class="container px-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body d-flex flex-column flex-lg-row justify-content-between align-items-lg-center p-4">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-clipboard-list text-primary fs-3"></i>
                        </div>
                        <div>
                            <h1 class="fw-bold text-dark mb-1">My Applications</h1>
                            <p class="text-muted mb-0">Manage and track your uploaded WebGL and 360° applications.</p>
                        </div>
                    </div>
                    <div class="mt-3 mt-lg-0">
                        <button class="btn btn-primary" wire:click="createNewApplication">
                            <i class="fas fa-plus me-1"></i> NEW APPLICATION
                        </button>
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

            <div class="row">
                @forelse ($applications as $application)
                    @php
                        $latestVersion = $application->versions()->latest('created_at')->first();
                        $typeColor = $latestVersion?->type === 'webgl' ? '#0d6efd' : '#ffc107';
                        $typeLabel = strtoupper($latestVersion->type ?? 'N/A');
                    @endphp

                    <div class="col-lg-3 col-md-6 mb-4" wire:key="application-{{ $application->id }}">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center d-flex flex-column">

                                {{-- 🔗 Thumbnail as link to Version Page --}}
                                <a href="{{ route('application.versions', $application->id) }}"
                                    class="position-relative d-block mb-3">
                                    <img src="{{ $latestVersion && $latestVersion->thumbnail_path
                                        ? Storage::url($latestVersion->thumbnail_path)
                                        : 'https://ui-avatars.com/api/?name=' . urlencode($application->name) . '&background=random' }}"
                                        alt="Thumbnail" class="img-fluid rounded shadow-sm"
                                        style="width: 100%; height: 250px; object-fit: cover;" />

                                    {{-- 🏷️ Type Badge --}}
                                    @if ($latestVersion)
                                        <span class="position-absolute top-0 end-0 m-2 fw-bold"
                                            style="
                                    background-color: {{ $typeColor }};
                                    color: #fff;
                                    font-size: 0.75rem;
                                    padding: 5px 10px;
                                    border-radius: 5px;
                                    box-shadow: 0 2px 4px rgba(0,0,0,0.3);
                                ">
                                            {{ $typeLabel }}
                                        </span>
                                    @endif
                                </a>

                                {{-- 📝 Name + Description --}}
                                <h5 class="fw-bold mb-1">{{ $application->name }}</h5>
                                <p class="text-muted small">{{ Str::limit($application->description, 50) }}</p>
                                @if (auth()->user()->role === 'admin')
                                    <div class="d-flex align-items-center justify-content-center mt-1 mb-3">
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-user me-1"></i>
                                            {{ $application->creator->name ?? 'Unknown' }}
                                        </span>
                                    </div>
                                @endif
                                {{-- ✏️ Edit / 🗑️ Delete --}}
                                <div class="d-flex justify-content-center gap-2 mb-2">
                                    {{-- ▶️ Run Preview --}}
                                    <div class="d-flex justify-content-center">
                                        @if ($latestVersion && $latestVersion->type === 'webgl' && $latestVersion->webgl_path)
                                            <a href="{{ Storage::url($latestVersion->webgl_path) }}" target="_blank"
                                                class="btn btn-outline-success btn-sm">
                                                <i class="fas fa-play me-1"></i> Run
                                            </a>
                                        @elseif ($latestVersion && $latestVersion->type === '360video' && $latestVersion->video360_path)
                                            <a href="{{ route('applications.preview', $application->id) }}"
                                                target="_blank" class="btn btn-outline-success btn-sm">
                                                <i class="fas fa-play me-1"></i> Run
                                            </a>
                                        @else
                                            <button class="btn btn-outline-secondary btn-sm" disabled>
                                                <i class="fas fa-ban me-1"></i> No Preview
                                            </button>
                                        @endif
                                    </div>
                                    <button class="btn btn-outline-secondary btn-sm"
                                        wire:click="selectItem({{ $application->id }}, 'editApplication')">
                                        <i class="fas fa-pen"></i> Edit
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm"
                                        onclick="confirmDelete({{ $application->id }})">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>



                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <h4>No Applications Found</h4>
                    </div>
                @endforelse
            </div>



        </div>


        <!-- Modal for Creating/Editing Application -->
        <div wire:ignore.self class="modal fade" tabindex="-1" id="application_modal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h3 class="modal-title">
                            {{ $action === 'editApplication' && $model_id ? 'Edit Application' : 'Upload Application' }}
                        </h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        @livewire('application.application-form', ['model_id' => $model_id], key($model_id ? 'edit-' . $model_id : 'create-' . $iteration))
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS Event Handlers -->
    @push('scripts')
        <script>
            window.addEventListener('openApplicationModal', () => {
                const modal = new bootstrap.Modal(document.getElementById('application_modal'));
                modal.show();
            });

            document.getElementById('application_modal').addEventListener('hidden.bs.modal', function() {
                Livewire.emit('resetApplicationForm');
                @this.set('action', null);
                @this.set('model_id', null);
            });

            function confirmDelete(id) {
                Swal.fire({
                    html: `Once deleted, you will not be able to recover this application!`,
                    icon: "warning",
                    buttonsStyling: false,
                    showCancelButton: true,
                    cancelButtonText: 'Cancel',
                    confirmButtonText: "Yes, delete it!",
                    reverseButtons: true,
                    customClass: {
                        confirmButton: "btn btn-danger",
                        cancelButton: 'btn btn-secondary'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        @this.call('deleteApplication', id);
                    }
                });
            }
        </script>
    @endpush
</div>
