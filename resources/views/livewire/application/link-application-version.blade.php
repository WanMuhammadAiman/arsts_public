<div>

    {{-- Success Message --}}
    @if ($statusMessage)
        <div class="alert alert-success mb-3">
            {{ $statusMessage }}
        </div>
    @endif

    {{-- Course Selection --}}
    <div class="form-group mb-2">
        <label class="fw-bold">Select Course to Link</label>
        <select wire:model="selectedCourseId" class="form-select" @if ($courses->isEmpty()) disabled @endif>
            <option value="">-- Choose a Course --</option>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}">
                    {{ $course->name }}
                    @if (auth()->user()->role === 'admin' && $course->lecturer)
                        &nbsp;|&nbsp;
                        <span class="text-muted fst-italic">Lecturer: {{ $course->lecturer->name }}</span>
                    @endif
                </option>
            @endforeach

        </select>
        @error('selectedCourseId')
            <span class="text-danger">{{ $message }}</span>
        @enderror

        @if ($courses->isEmpty())
            <small class="text-muted fst-italic mt-1 d-block">
                No courses available. Create one or unlink existing first.
            </small>
        @endif
    </div>

    {{-- Link Button --}}
    <div class="d-flex justify-content-end mt-3">
        <button wire:click="linkVersion" class="btn btn-success"
            title="{{ $courses->isEmpty() ? 'All courses already linked to a version of this app' : 'Link selected version' }}"
            @if ($courses->isEmpty()) disabled @endif>
            <i class="fa-solid fa-link me-1"></i> Link to Course
        </button>
    </div>
</div>

{{-- Close Modal Handler --}}
@push('scripts')
    <script>
        window.addEventListener('closeLinkModal', () => {
            const modal = bootstrap.Modal.getInstance(document.getElementById('link_modal'));
            if (modal) modal.hide();
        });
    </script>
@endpush
