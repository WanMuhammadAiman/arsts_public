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

    <form wire:submit.prevent="save" enctype="multipart/form-data">
        <div class="card">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Title</label>
                    <input type="text" wire:model="title" class="form-control">
                    @error('title') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea wire:model="instruction" class="form-control" rows="4"></textarea>
                    @error('instruction') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">File Upload (max:20MB)</label>
                    <div x-data="{ isUploading: false, progress: 0 }"
                         x-on:livewire-upload-start="isUploading = true"
                         x-on:livewire-upload-finish="isUploading = false"
                         x-on:livewire-upload-error="isUploading = false"
                         x-on:livewire-upload-progress="progress = $event.detail.progress">
                        <div wire:loading wire:target="file"><i class="mdi mdi-loading mdi-spin mdi-24px"></i></div>
                        <input type="file" wire:model="file" class="btn btn-info w-100">
                        @error('file') <span class="text-danger">{{ $message }}</span> @enderror
                        <div x-show="isUploading">
                            <progress max="100" x-bind:value="progress"></progress>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </div>
    </form>
</div>
