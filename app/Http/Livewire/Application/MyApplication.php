<?php

namespace App\Http\Livewire\Application;

use App\Models\Application;
use App\Models\CourseApplication;
use Livewire\Component;
use Illuminate\Support\Facades\Storage;

class MyApplication extends Component
{
    public $application;
    public $action;
    public $model_id;
    public $iteration = 0;
    public $search = '';
    public $typeFilter = '';

    protected $listeners = [
        'getApplicationId',
        'applicationSaved' => '$refresh',
    ];

    public function createNewApplication()
    {
        $this->model_id = null;
        $this->action = 'createApplication';
        $this->application = null;
        $this->iteration++;
        $this->dispatch('resetApplicationForm');
        $this->dispatch('openApplicationModal');
    }

    public function selectItem($modelid, $action)
    {
        $this->application = Application::find($modelid);
        $this->model_id = $modelid;

        if ($action === 'editApplication') {
            $this->action = 'editApplication';
            $this->dispatch('openApplicationModal');
        } else {
            $this->action = $action;
        }
    }

    public function deleteApplication($id)
    {
        $app = Application::find($id);

        if ($app) {
            CourseApplication::where('application_id', $app->id)->delete();
            $app->versions()->delete();
            $app->delete();

            session()->flash('message', 'Application deleted successfully.');
            $this->dispatch('toastr', [
                'status' => 'success',
                'message' => 'Application deleted successfully.'
            ]);
        } else {
            session()->flash('error', 'Application not found.');
            $this->dispatch('toastr', [
                'status' => 'error',
                'message' => 'Application not found.'
            ]);
        }
    }

    public function getApplicationId($id)
    {
        $this->application = Application::find($id);
        $this->model_id = $id;
        $this->dispatch('populateApplicationForm', $this->application);
    }

    public function handlePreview($applicationId)
    {
        $application = Application::with('versions')->find($applicationId);

        if (!$application) {
            $this->dispatch('toastr', [
                'status' => 'error',
                'message' => 'Application not found!'
            ]);
            return;
        }

        $latestVersion = $application->versions()->where('is_latest', true)->first();

        if (!$latestVersion) {
            $this->dispatch('toastr', [
                'status' => 'error',
                'message' => 'No version available to preview.'
            ]);
            return;
        }

        if ($latestVersion->type === 'webgl' && $latestVersion->webgl_path) {
            return redirect()->to(Storage::url($latestVersion->webgl_path));
        }

        if ($latestVersion->type === '360video' && $latestVersion->video360_path) {
            return redirect()->to(Storage::url($latestVersion->video360_path));
        }

        $this->dispatch('toastr', [
            'status' => 'error',
            'message' => 'Preview file not found.'
        ]);
    }

    public function render()
    {
        if (auth()->user()->role === 'admin') {
            $applications = Application::with('creator')
                ->where(function ($query) {
                    $query->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%');
                })
                ->whereHas('versions', function ($query) {
                    if ($this->typeFilter === 'webgl') {
                        $query->where('type', 'webgl');
                    } elseif ($this->typeFilter === '360video') {
                        $query->where('type', '360video');
                    }
                })
                ->latest()
                ->get();
        } else {
            $applications = Application::with('creator')
                ->where('created_by', auth()->id())
                ->where(function ($query) {
                    $query->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%');
                })
                ->whereHas('versions', function ($query) {
                    if ($this->typeFilter === 'webgl') {
                        $query->where('type', 'webgl');
                    } elseif ($this->typeFilter === '360video') {
                        $query->where('type', '360video');
                    }
                })
                ->latest()
                ->get();
        }

        return view('livewire.application.my-application', compact('applications'));
    }
}
