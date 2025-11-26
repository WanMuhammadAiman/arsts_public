<?php

namespace App\Http\Livewire\Application;

use App\Models\Application;
use App\Models\ApplicationVersion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;


class VersionForm extends Component
{
    use WithFileUploads;

    public Application $application;
    public $version_number;
    public $changelog;
    public $thumbnail;
    public $webgl_zip;
    public $video360_file;
    public $statusMessage = null;
    public $version_id = null;
    public $upload_type;
    public $latestVersion;

    protected $listeners = ['resetVersionForm' => 'resetForm'];

    public function mount(Application $application, $version_id = null)
    {
        $this->application = $application;
        $this->version_id = $version_id;

        if ($version_id) {
            $this->loadVersion();
        } else {
            $latest = $this->application->versions()->latest('created_at')->first();
            $this->latestVersion = $latest?->version ?? 'None';
            $this->upload_type = $latest?->type ?? 'webgl';

            if (!$latest) {
                $this->version_number = '1.0.0';
            } elseif (preg_match('/^(\d+)\.(\d+)\.(\d+)$/', $latest->version, $matches)) {
                $major = (int) $matches[1];
                $minor = (int) $matches[2];
                $patch = (int) $matches[3] + 1;
                $this->version_number = "$major.$minor.$patch";
            } else {
                $this->version_number = '1.0.0';
            }
        }
    }

    public function loadVersion()
    {
        $version = ApplicationVersion::find($this->version_id);

        if ($version) {
            $this->version_number = $version->version;
            $this->changelog = $version->changelog;
            $this->upload_type = $version->type;
        }
    }

    public function store()
    {
        $rules = [
            'version_number' => 'required|string|max:10',
            'changelog' => $this->version_id ? 'nullable|string|max:1000' : 'required|string|max:1000',
            'upload_type' => 'required|in:webgl,360video',
            'thumbnail' => $this->version_id ? 'nullable|image|max:4096' : 'required|image|max:4096',
        ];

        if ($this->upload_type === 'webgl') {
            $rules['webgl_zip'] = $this->version_id ? 'nullable|mimes:zip|max:1048576' : 'required|mimes:zip|max:1048576';
        } elseif ($this->upload_type === '360video') {
            $rules['video360_file'] = $this->version_id ? 'nullable|mimes:webm|max:1048576' : 'required|mimes:webm|max:1048576';
        }

        $this->validate($rules);

        $thumbPath = $this->handleUpload($this->thumbnail, 'version-thumbnails');
        $webglPath = $this->upload_type === 'webgl' ? $this->handleAndExtract($this->webgl_zip, 'webgl', $this->version_number) : null;
        $videoPath = $this->upload_type === '360video'
            ? $this->handleUpload($this->video360_file, 'application-video360', $this->version_number)
            : null;
        $version = $this->version_id ? ApplicationVersion::find($this->version_id) : new ApplicationVersion();

        $version->application_id = $this->application->id;
        $version->version = $this->version_number;
        $version->changelog = $this->changelog;
        $version->programmer_name = Auth::user()->name;
        $version->programmer_email = Auth::user()->email;
        $version->type = $this->upload_type;

        if (!$this->version_id) {
            ApplicationVersion::where('application_id', $this->application->id)->update(['is_latest' => false]);
            $version->is_latest = true;
        }

        if ($thumbPath) {
            $version->thumbnail_path = $thumbPath;
        }

        if ($this->upload_type === 'webgl' && $webglPath) {
            $version->webgl_path = $webglPath;
        }

        if ($this->upload_type === '360video' && $videoPath) {
            $version->video360_path = $videoPath;
        }

        $version->save();
        $lecturers = \App\Models\User::where('role', 'lecturer')
            ->whereHas('courses.applications', function ($q) {
                $q->where('application_id', $this->application->id);
            })->get();

        foreach ($lecturers as $lecturer) {
            \App\Models\Notification::create([
                'user_id' => $lecturer->id,
                'application_id' => $this->application->id,
                'version_id' => $version->id,
                'title' => 'New version ' . $version->version . ' available: ' . $this->application->name,
                'message' => $version->changelog,
            ]);
        }
        $this->statusMessage = $this->version_id ? 'Version updated successfully.' : 'Version uploaded successfully.';
        $this->dispatch('versionSaved');
        $this->resetForm();
    }

    private function handleUpload($file, $folder, $version = null)
    {
        if ($file instanceof \Illuminate\Http\UploadedFile) {
            $filename = \Illuminate\Support\Str::uuid() . '_' . $file->getClientOriginalName();

            if ($version) {
                $versionFolder = \Illuminate\Support\Str::slug($this->application->name) . "_v" . $version . "_" . time();
                $fullPath = "public/{$folder}/{$versionFolder}";
            } else {
                $fullPath = "public/{$folder}";
            }

            return $file->storeAs($fullPath, $filename);
        }
        return null;
    }

    private function handleAndExtract($zipFile, $typeFolder, $version)
    {
        if (!$zipFile instanceof \Illuminate\Http\UploadedFile) return null;

        $folderName = \Illuminate\Support\Str::slug($this->application->name) . "_v" . $version . "_" . time();
        $extractPath = "public/application-{$typeFolder}/unzipped/{$folderName}";
        $zipStored = $zipFile->storeAs("public/application-{$typeFolder}", $zipFile->getClientOriginalName());

        $zip = new \ZipArchive;
        if ($zip->open(storage_path('app/' . $zipStored)) === true) {
            $zip->extractTo(storage_path('app/' . $extractPath));
            $zip->close();
            Storage::delete($zipStored);
            return $extractPath . '/index.html';
        }

        return null;
    }

    public function resetForm()
    {
        $this->reset([
            'version_id',
            'version_number',
            'changelog',
            'thumbnail',
            'webgl_zip',
            'video360_file',
            'upload_type',
            'statusMessage',
        ]);
    }

    public function render()
    {
        return view('livewire.application.version-form');
    }
}
