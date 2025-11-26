<div>

    {{-- Student Selection --}}
    <div class="mb-3">

        <select id="student-select" class="form-select" wire:model.defer="selectedStudentId"
            wire:key="student-dropdown-{{ $courseId }}">
            <option value="">-- Choose a student --</option>
            @forelse ($students as $student)
                <option value="{{ $student->id }}">
                    {{ $student->name }} ({{ $student->email }})
                </option>
            @empty
                <option disabled>All students already enrolled</option>
            @endforelse
        </select>
        @error('selectedStudentId')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Add Button --}}
    <div class="d-flex justify-content-end">
        <button wire:click="enroll" wire:loading.attr="disabled" wire:target="enroll" class="btn btn-primary">
            <span wire:loading.remove wire:target="enroll">
                <i class="fas fa-user-plus me-1"></i> Add
            </span>
            <span wire:loading wire:target="enroll">
                <span class="spinner-border spinner-border-sm text-light" role="status" aria-hidden="true"></span>
                Adding...
            </span>
        </button>
    </div>
</div>
