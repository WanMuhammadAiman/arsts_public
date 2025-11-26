<div>
    {{-- Flash Messages --}}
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
                        <i class="fas fa-book text-primary fs-3"></i>
                    </div>
                    <div>
                        <h1 class="fw-bold text-dark mb-1">{{ strtoupper($course->name) }}</h1>
                        <p class="text-muted mb-0 mt-1">View resources and materials for this course.</p>
                    </div>
                </div>
                @if (Auth::user()->id === $course->lecturer_id)
                    <div class="mt-3 mt-lg-0">
                        <button class="btn btn-primary" wire:click="createNewContent">
                            <i class="fas fa-plus me-1"></i> ADD RESOURCE
                        </button>
                    </div>
                @endif
            </div>
        </div>

        <!-- Contents List -->
        <div class="row">
            @forelse ($contents as $content)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="fw-bold mb-2">{{ $content->title }}</h5>
                                <p class="text-muted mb-3">{{ Str::limit($content->instruction, 100) }}</p>
                                @if ($content->file_name)
                                    <div class="mb-2">


                                        <a href="{{ Storage::url($content->file_path) }}" target="_blank"
                                            class="ms-0 text-decoration-none">
                                            {{ $content->file_name }}
                                        </a>
                                    </div>
                                    <span
                                        class="badge
    @if (strtolower($content->file_type) === 'pdf') bg-danger
    @elseif (in_array(strtolower($content->file_type), ['doc', 'docx'])) bg-primary
    @elseif (in_array(strtolower($content->file_type), ['ppt', 'pptx'])) bg-warning
    @elseif (in_array(strtolower($content->file_type), ['xls', 'xlsx', 'csv'])) bg-success
    @elseif (in_array(strtolower($content->file_type), ['zip', 'rar'])) bg-secondary
    @elseif (in_array(strtolower($content->file_type), ['png', 'jpg', 'jpeg'])) bg-info
    @elseif (strtolower($content->file_type) === 'mp4') bg-purple
    @elseif (strtolower($content->file_type) === 'txt') bg-dark
    @else bg-secondary @endif">
                                        {{ strtoupper($content->file_type) }}
                                    </span>
                                @endif
                            </div>
                            @if (Auth::user()->id === $course->lecturer_id)
                                <div class="d-flex justify-content-end gap-2 mt-3">
                                    <button class="btn btn-outline-warning btn-sm"
                                        wire:click="selectItem({{ $content->id }}, 'editContent')">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm"
                                        onclick="confirmDeleteContent({{ $content->id }})">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted">
                    No content added yet.
                </div>
            @endforelse
        </div>


    </div>

    <!-- Modal: Content Form -->
    <div wire:ignore.self class="modal fade" tabindex="-1" id="content_modal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h3 class="modal-title">
                        {{ $action === 'editContent' && $model_id ? 'Edit Resource' : 'Add Resource' }}
                    </h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    @livewire('course.content-form', ['courseId' => $course->id, 'contentId' => $model_id], key('content-form-' . $iteration))
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            window.addEventListener('openContentModal', () => {
                const modal = new bootstrap.Modal(document.getElementById('content_modal'));
                modal.show();
            });

            document.getElementById('content_modal').addEventListener('hidden.bs.modal', function() {
                Livewire.emit('resetContentForm');
                @this.set('action', null);
                @this.set('model_id', null);
            });

            function confirmDeleteContent(id) {
                Swal.fire({
                    html: `Once deleted, you will not be able to recover this resource!`,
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
                        @this.call('deleteContent', id);
                    }
                });
            }
        </script>
    @endpush
</div>
