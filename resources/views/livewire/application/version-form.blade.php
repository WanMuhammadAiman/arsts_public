<div>
    @if ($statusMessage)
        <div class="alert alert-success position-relative mb-4" role="alert" style="padding-right: 40px;">
            {{ $statusMessage }}
            <span onclick="this.parentElement.style.display='none';"
                  style="position: absolute; top: 50%; transform: translateY(-50%); right: 15px; cursor: pointer; font-size: 20px; font-weight: bold; color: #000;">×</span>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-12">
            <form wire:submit.prevent="store" enctype="multipart/form-data">
                <div class="card">


                    <div class="card-body">
                        <div class="row">

                            <!-- Version Number -->
                            <div class="col-md-6">
                                @if ($latestVersion && !$version_id)
                                    <div class="alert alert-info small mb-2">
                                        Latest version: <strong>{{ $latestVersion }}</strong>
                                    </div>
                                @endif

                                <label class="fw-bold required">Version Number</label>
                                <input wire:model="version_number" type="text" class="form-control"
                                       placeholder="e.g. 1.0.1">
                                <small class="text-muted">Auto-generated. You may adjust manually.</small>
                                @error('version_number') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <!-- Changelog -->
                            <div class="col-md-6">
                                <label class="fw-bold">What's New</label>
                                <textarea wire:model="changelog" class="form-control" rows="3"></textarea>
                                @error('changelog') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <!-- Thumbnail Upload -->
                            <div class="col-md-6 mt-3">
                                <label class="fw-bold required">Thumbnail</label>
                                <input type="file" wire:model="thumbnail" class="form-control" />
                                @error('thumbnail') <span class="text-danger">{{ $message }}</span> @enderror

                                @if ($thumbnail instanceof \Livewire\TemporaryUploadedFile)
                                    <img src="{{ $thumbnail->temporaryUrl() }}"
                                         style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-top: 10px;" />
                                @endif
                            </div>

                            <!-- Upload File Based on Type -->
                            @if ($upload_type === 'webgl')
                                <div class="col-md-6 mt-3">
                                    <label class="fw-bold required">WebGL ZIP File</label>
                                    <input type="file" wire:model="webgl_zip" class="form-control" />
                                    @error('webgl_zip') <span class="text-danger">{{ $message }}</span> @enderror

                                    <div wire:loading wire:target="webgl_zip" class="mt-2">
                                        <span class="spinner-border spinner-border-sm text-primary" role="status"></span>
                                        <span>Uploading zip...</span>
                                    </div>

                                    <span class="text-primary d-block mt-1">Max: 1GB (.zip format only)</span>
                                </div>
                            @elseif ($upload_type === '360video')
                                <div class="col-md-6 mt-3">
                                    <label class="fw-bold required">360° Video File (.webm)</label>
                                    <input type="file" wire:model="video360_file" class="form-control" />
                                    @error('video360_file') <span class="text-danger">{{ $message }}</span> @enderror

                                    <div wire:loading wire:target="video360_file" class="mt-2">
                                        <span class="spinner-border spinner-border-sm text-primary" role="status"></span>
                                        <span>Uploading video...</span>
                                    </div>

                                    <span class="text-primary d-block mt-1">Max: 1GB (.webm format only)</span>
                                </div>
                            @endif

                        </div>
                    </div>

                    <div class="card-footer text-end">
                        <button type="submit" class="btn btn-success">
                            {{ $version_id ? 'Update Version' : 'Upload Version' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
