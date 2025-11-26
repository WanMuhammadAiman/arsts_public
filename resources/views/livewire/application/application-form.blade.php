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

                            <!-- Application Name -->
                            <div class="col-md-6">
                                <label class="fw-bold required">Application Name</label>
                                <input wire:model="name" type="text" class="form-control" />
                                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <!-- Description -->
                            <div class="col-md-6">
                                <label class="fw-bold">Description</label>
                                <textarea wire:model="description" class="form-control" rows="3"></textarea>
                                @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            @if (!$application)
                                <!-- Upload Type Selector -->
                                <div class="col-md-6 mt-3">
                                    <label class="fw-bold required">Upload Type</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="upload_type"
                                            wire:model="upload_type" id="webgl" value="webgl">
                                        <label class="form-check-label" for="webgl">WebGL (.zip)</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="upload_type"
                                            wire:model="upload_type" id="video360" value="360video">
                                        <label class="form-check-label" for="video360">360° Video (.webm)</label>
                                    </div>
                                    @error('upload_type') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <!-- Thumbnail Upload -->
                                <div class="col-md-6 mt-3">
                                    <label class="fw-bold">Thumbnail Upload</label>
                                    <input type="file" wire:model="thumbnail_path" class="form-control" />
                                    @error('thumbnail_path') <span class="text-danger">{{ $message }}</span> @enderror

                                    @if ($thumbnail_path instanceof \Livewire\TemporaryUploadedFile)
                                        <img src="{{ $thumbnail_path->temporaryUrl() }}"
                                             style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-top: 10px;" />
                                    @endif
                                </div>

                                <!-- Upload File (WebGL or 360 Video) -->
                                @if ($upload_type === 'webgl')
                                    <div class="col-md-6 mt-3">
                                        <label class="fw-bold required">WebGL Zip File</label>
                                        <input type="file" wire:model="webgl_path" class="form-control" />
                                        @error('webgl_path') <span class="text-danger">{{ $message }}</span> @enderror

                                        <div wire:loading wire:target="webgl_path" class="mt-2">
                                            <span class="spinner-border spinner-border-sm text-primary" role="status"></span>
                                            <span>Uploading zip...</span>
                                        </div>

                                        <span class="text-primary d-block mt-1">Max: 1GB (.zip format only)</span>
                                    </div>
                                @elseif ($upload_type === '360video')
                                    <div class="col-md-6 mt-3">
                                        <label class="fw-bold required">360° Video (.webm)</label>
                                        <input type="file" wire:model="video360_path" class="form-control" />
                                        @error('video360_path') <span class="text-danger">{{ $message }}</span> @enderror

                                        <div wire:loading wire:target="video360_path" class="mt-2">
                                            <span class="spinner-border spinner-border-sm text-primary" role="status"></span>
                                            <span>Uploading video...</span>
                                        </div>

                                        <span class="text-primary d-block mt-1">Max: 1GB (.webm format only)</span>
                                    </div>
                                @endif
                            @endif

                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="card-footer text-end">
                        <button type="submit" class="btn btn-success">
                            {{ $application ? 'Update' : 'Upload' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
