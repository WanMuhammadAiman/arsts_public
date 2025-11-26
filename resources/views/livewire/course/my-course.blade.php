<div>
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
                            <h1 class="fw-bold text-dark mb-1">My Courses</h1>
                            <p class="text-muted mb-0">View your courses and learning resources here.</p>
                        </div>
                    </div>
                    @if (in_array(auth()->user()->role, ['admin', 'lecturer']))
                        <div class="mt-3 mt-lg-0">
                            <button class="btn btn-primary" wire:click="createNewCourse">
                                <i class="fas fa-plus me-1"></i> NEW COURSE
                            </button>
                        </div>
                    @endif

                </div>
            </div>

            <!-- Courses List -->
            <div class="row">
                @forelse ($courses as $course)
                    <div class="col-lg-3 col-md-6 mb-4" wire:key="course-{{ $course->id }}">
                        <div class="card">
                            <div class="card-body text-center">

                                <!-- Thumbnail -->
                                <a href="{{ route('course.contents', $course->id) }}">
                                    <img src="{{ $course->thumbnail_path
                                        ? Storage::url($course->thumbnail_path)
                                        : 'https://ui-avatars.com/api/?name=' . urlencode($course->name) . '&background=random' }}"
                                        alt="Thumbnail"
                                        style="width: 100%; height: 250px; object-fit: cover; border-radius: 8px;"
                                        class="mb-3 shadow-sm">
                                </a>

                                <h5 class="card-title fw-bold">{{ strtoupper($course->name) }}</h5>
                                <p class="card-text text-muted small mb-1">
                                    {{ $course->enrollments_count ?? 0 }} Members
                                </p>
                                @if (auth()->user()->role === 'admin' && $course->lecturer)
                                    <p class="card-text text-muted small mb-2">
                                        <i class="fas fa-user text-primary me-1"></i> Lecturer:
                                        {{ $course->lecturer->name }}
                                    </p>
                                @endif
                                <!-- Edit / Delete -->
                                @if (in_array(auth()->user()->role, ['admin', 'lecturer']))
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-outline-secondary btn-sm"
                                            wire:click="selectItem({{ $course->id }}, 'editCourse')">
                                            <i class="fas fa-pen"></i>
                                        </button>
                                        <button class="btn btn-outline-danger btn-sm"
                                            onclick="confirmDelete({{ $course->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <button wire:click="openEnrollModal({{ $course->id }})"
                                            class="btn btn-outline-secondary btn-sm">
                                            <i class="fa-solid fa-user-plus"></i> Enroll
                                        </button>
                                    </div>
                                @endif
                                <!-- Apps + Materials -->
                                <div class="d-flex justify-content-center gap-2 mt-2">
                                    <a href="{{ route('course.apps', $course->id) }}"
                                        class="btn btn-outline-primary btn-sm">
                                        <i class="fa-solid fa-cubes"></i> Apps
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <h4>No Courses Found</h4>
                    </div>
                @endforelse
            </div>

        </div>

        <!-- Modal for Creating/Editing Course -->
        <div wire:ignore.self class="modal fade" tabindex="-1" id="course_modal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h3 class="modal-title">
                            {{ $action === 'editCourse' && $model_id ? 'Edit Course' : 'Create Course' }}
                        </h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        @livewire('course.course-form', ['model_id' => $model_id], key($model_id ? 'edit-' . $model_id : 'create-' . $iteration))
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal: Enrollment -->
        <div wire:ignore.self class="modal fade" tabindex="-1" id="enroll_modal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h3 class="modal-title">
                            <i class="fa-solid fa-user-plus text-primary me-2"></i> Enroll Students
                        </h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-4">

                        @if ($currentCourseId)
                            {{-- Section: Add Student --}}
                            <div class="card mb-4">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-3 text-muted text-uppercase">
                                        Add Student to:
                                        <span
                                            class="text-dark">{{ \App\Models\Course::find($currentCourseId)?->name ?? 'Course' }}</span>
                                    </h6>

                                    @livewire('course.enroll-students', ['courseId' => $currentCourseId], key('enroll-students-' . $refreshKey))
                                </div>
                            </div>

                            {{-- Section: Enrolled Students --}}
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-3 text-muted text-uppercase">Enrolled Students</h6>

                                    @livewire('course.enrolled-students-list', ['courseId' => $currentCourseId], key('enrolled-students-' . $refreshKey))
                                </div>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>


    </div>

    <!-- JS Event Handlers -->
    @push('scripts')
        <script>
            window.addEventListener('openCourseModal', () => {
                const modal = new bootstrap.Modal(document.getElementById('course_modal'));
                modal.show();
            });

            document.getElementById('course_modal').addEventListener('hidden.bs.modal', function() {
                Livewire.emit('resetCourseForm');
                @this.set('action', null);
                @this.set('model_id', null);
            });

            function confirmDelete(id) {
                Swal.fire({
                    html: `Once deleted, you will not be able to recover this course!`,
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
                        @this.call('deleteCourse', id);
                    }
                });
            }
            window.addEventListener('openEnrollModal', () => {
                const modal = new bootstrap.Modal(document.getElementById('enroll_modal'));
                modal.show();
            });
        </script>
    @endpush
</div>
