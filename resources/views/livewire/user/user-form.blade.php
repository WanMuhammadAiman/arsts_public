<div>
    <div class="card shadow-sm border-0">
        <div class="card-header  d-flex justify-content-between align-items-center">
            <h5 class="mb-0">👤 User Form</h5>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Name <span class="text-danger">*</span></label>
                    <input wire:model="name" type="text" class="form-control" placeholder="Enter name">
                    @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                    <input wire:model="email" type="email" class="form-control" placeholder="Enter email">
                    @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Password {{ $model_id ? '(optional)' : '*' }}</label>
                    <input wire:model="password" type="password" class="form-control" placeholder="Enter password">
                    @error('password') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Role <span class="text-danger">*</span></label>
                    <select wire:model="role" class="form-select">
                        <option value="">-- Choose Role --</option>
                        <option value="admin">Admin</option>
                        <option value="lecturer">Lecturer</option>
                        <option value="programmer">Programmer</option>
                        <option value="student">Student</option>
                    </select>
                    @error('role') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="card-footer d-flex justify-content-between align-items-center bg-light">
            @if (session()->has('message'))
                <span class="text-success fw-semibold">{{ session('message') }}</span>
            @endif

            <div class="d-flex gap-2">
                @if ($model_id)
                    <button wire:click="cancelUpdate" class="btn btn-outline-secondary">Cancel</button>
                    <button wire:click="store" class="btn btn-primary">Update</button>
                @else
                    <button wire:click="store" class="btn btn-success">Save</button>
                @endif
            </div>
        </div>
    </div>
</div>
