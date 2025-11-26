<div>
    {{-- START SECTION - COURSE FORM --}}
    @if ($statusMessage)
        <div class="alert alert-success position-relative mb-4" role="alert" style="padding-right: 40px;">
            {{ $statusMessage }}
            <span onclick="this.parentElement.style.display='none';"
                  style="position: absolute; top: 50%; transform: translateY(-50%); right: 15px; cursor: pointer; font-size: 20px; font-weight: bold; color: #000;">×</span>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-12">
            <div class="card">


                <div class="card-body">
                    <div class="row">
                        <!-- Course Name -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label fw-bold required">Course Name</label>
                                <input wire:model="name" type="text" class="form-control">
                                @error('name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Thumbnail Upload -->

                            <div class="col-md-6">
                                <div class="card bg-light-secondary mt-md-0 mt-3">
                                    <div class="card-body">
                                        <label class="control-label fw-bold">Course Thumbnail</label>
                                        <input type="file" wire:model="thumbnail_path" class="btn btn-danger w-100" />
                                        <span class="text-primary">(Image only)</span>
                                        @error('thumbnail_path')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror

                                        <div class="d-flex flex-row justify-content-center mt-2">
                                            @php
                                                $imageStyle = 'width: 100%; height: 200px; object-fit: cover; border-radius: 8px;';
                                            @endphp

                                            @if ($thumbnail_path instanceof \Livewire\TemporaryUploadedFile)
                                                <img src="{{ $thumbnail_path->temporaryUrl() }}"
                                                     style="{{ $imageStyle }}" alt="Thumbnail Preview">
                                            @elseif ($course && $course->thumbnail_path)
                                                <img src="{{ Storage::url($course->thumbnail_path) }}"
                                                     style="{{ $imageStyle }}" alt="Existing Thumbnail">
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                    </div>
                </div>

                <div class="card-footer text-end">
                    <button wire:click="store" type="submit" class="btn btn-primary">
                        {{ $course ? 'Update' : 'Save' }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('livewire:init', function () {
                const inputFile = document.querySelector('input[type="file"][wire\\:model="thumbnail_path"]');
                if (inputFile) {
                    inputFile.addEventListener('change', function (e) {
                        const file = e.target.files[0];
                        if (!file) return;

                        const img = new Image();
                        img.onload = function () {
                            if (img.width < 500 || img.height < 300) {
                                alert('Image resolution too small. Recommended at least 500x300.');
                                e.target.value = '';
                            }
                        };
                        img.src = URL.createObjectURL(file);
                    });
                }
            });
        </script>
    @endpush
</div>
