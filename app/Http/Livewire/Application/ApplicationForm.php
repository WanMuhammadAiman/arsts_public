<?php

namespace App\Http\Livewire\Application;

use App\Models\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class ApplicationForm extends Component
{
    use WithFileUploads;

    public $name;
    public $description;
    public $thumbnail_path;
    public $webgl_path;
    public $video360_path;
    public $upload_type;
    public $application = null;
    public $model_id = null;
    public $statusMessage = null;

    protected $listeners = [
        'getApplicationId',
        'resetApplicationForm' => 'onResetApplicationForm',
    ];

    public function mount($model_id = null)
    {
        $this->model_id = $model_id;

        if ($this->model_id) {
            $this->getApplicationId($this->model_id); // ✅ FIXED
        }
    }

    public function getApplicationId($model_id)
    {
        $this->application = Application::find($model_id);

        if ($this->application) {
            $this->model_id = $this->application->id;
            $this->name = $this->application->name;
            $this->description = $this->application->description;
            $this->thumbnail_path = $this->application->thumbnail_path;
            $this->webgl_path = $this->application->webgl_path;
        }
    }

    public function onResetApplicationForm()
    {
        if (!$this->model_id) {
            $this->resetForm();
        }
    }

    public function updatedUploadType()
    {
        $this->video360_path = null;
        $this->webgl_path = null;
    }

    public function store()
    {
        $isEdit = $this->model_id !== null;

        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
        ];

        if (!$isEdit) {
            $rules['upload_type'] = 'required|in:webgl,360video';
            $rules['thumbnail_path'] = 'required|image|max:4096';

            if ($this->upload_type === 'webgl') {
                $rules['webgl_path'] = 'required|file|mimes:zip|max:1024000'; // ~1GB
            } elseif ($this->upload_type === '360video') {
                $rules['video360_path'] = 'required|file|mimetypes:video/webm|max:1024000';
            }
        }

        $this->validate($rules);
        $thumbnailPath = null;
        $webglExtractPath = null;
        $videoPath = null;
        $applicationFilePath = null;

        if ($this->thumbnail_path) {
            $thumbnailPath = $this->handleFileUpload($this->thumbnail_path, 'application-thumbnails');
        }

        if ($this->upload_type === 'webgl' && $this->webgl_path) {
            $webglExtractPath = $this->handleWebglZipUpload($this->webgl_path, 'application-webgl');
            $applicationFilePath = $webglExtractPath;
        } elseif ($this->upload_type === '360video' && $this->video360_path) {
            $videoPath = $this->handleFileUpload($this->video360_path, 'application-video360');
            $applicationFilePath = $videoPath;
        }

        $app = $this->application ?? new Application();

        $app->name = $this->name;
        $app->description = $this->description;

        if (!$this->model_id) {
            $app->created_by = Auth::id();
            $app->thumbnail_path = $thumbnailPath;
            $app->webgl_path = $applicationFilePath;
        }

        $app->save();

        if (!$this->model_id && $applicationFilePath) {
            \App\Models\ApplicationVersion::create([
                'application_id' => $app->id,
                'version' => '1.0.0',
                'changelog' => 'Initial version',
                'webgl_path' => $webglExtractPath,
                'video360_path' => $videoPath,
                'thumbnail_path' => $thumbnailPath,
                'programmer_name' => Auth::user()->name,
                'programmer_email' => Auth::user()->email,
                'is_latest' => true,
                'type' => $this->upload_type,
            ]);
        }

        $this->statusMessage = $this->model_id ? 'Application successfully updated.' : 'New application successfully uploaded.';
        $this->dispatch('applicationSaved');

        if (!$this->model_id) {
            $this->resetForm();
        }
    }

    private function handleFileUpload($file, $folder)
    {
        if ($file instanceof \Illuminate\Http\UploadedFile) {
            $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $fileNameToStore = $filename . '_' . time() . '.' . $extension;

            if ($folder === 'application-video360') {
                ini_set('memory_limit', '1024M');
                ini_set('max_execution_time', 300);
            }

            return $file->storeAs("public/{$folder}", $fileNameToStore);
        }

        return null;
    }

    private function handleWebglZipUpload($file, $folder)
    {
        if ($file instanceof \Illuminate\Http\UploadedFile) {
            $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $uniqueFolder = $filename . '_' . time();
            $storagePath = "public/{$folder}/unzipped/{$uniqueFolder}";

            $zipFilePath = $file->storeAs("public/{$folder}", $file->getClientOriginalName());
            $zip = new \ZipArchive;

            if ($zip->open(storage_path('app/' . $zipFilePath)) === TRUE) {
                $zip->extractTo(storage_path('app/' . $storagePath));
                $zip->close();
            }

            Storage::delete($zipFilePath);
            return $storagePath . '/index.html';
        }

        return null;
    }

    public function resetForm()
    {
        $this->name = '';
        $this->description = '';
        $this->thumbnail_path = '';
        $this->webgl_path = '';
        $this->video360_path = '';
        $this->upload_type = 'webgl';
        $this->statusMessage = null;
    }

    public function render()
    {
        return view('livewire.application.application-form');
    }
}
