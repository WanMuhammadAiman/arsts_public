
<div class="p-4">
    <h5 class="fw-bold mb-3">Update Profile</h5>

    @if (session()->has('message'))
        <div class="alert alert-success position-relative" style="padding-right: 40px;">
            {{ session('message') }}
            <span onclick="this.parentElement.style.display='none';"
                style="position: absolute; top: 50%; transform: translateY(-50%); right: 15px; cursor: pointer; font-size: 20px; font-weight: bold;">×</span>
        </div>
    @endif

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" wire:model="name" class="form-control">
        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" wire:model="email" class="form-control">
        @error('email')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Current Password</label>
       <input type="password" wire:model="current_password" class="form-control" wire:key="current-password-{{ $inputKey }}">
        @error('current_password')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">New Password (Optional)</label>
        <input type="password" wire:model="password" class="form-control" wire:key="new-password-{{ $inputKey }}">
        @error('password')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="d-flex justify-content-end">
        <button wire:click="update" wire:loading.attr="disabled" wire:target="update" class="btn btn-primary">
            <span wire:loading.remove wire:target="update">Save</span>
            <span wire:loading wire:target="update">
                <i class="fas fa-spinner fa-spin me-1"></i> Saving...
            </span>
        </button>
    </div>
</div>
