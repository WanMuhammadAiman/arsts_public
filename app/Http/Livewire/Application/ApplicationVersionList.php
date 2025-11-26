<?php

namespace App\Http\Livewire\Application;

use App\Models\Application;
use App\Models\ApplicationVersion;
use Livewire\Component;

class ApplicationVersionList extends Component
{
    public Application $application;
    public $action;
    public $version_id;
    public $version;
    public $iteration = 0;

    protected $listeners = [
        'versionSaved' => '$refresh',
        'getVersionId',
    ];

    public function mount(Application $application)
    {
        $this->application = $application;
    }

    public function uploadNewVersion()
    {
        $this->version_id = null;
        $this->action = 'uploadVersion';
        $this->iteration++;
        $this->dispatch('resetVersionForm');
        $this->dispatch('openVersionModal');
    }

    public function selectVersion($id, $action)
    {
        $this->version_id = $id;
        $this->version = ApplicationVersion::find($id);

        if ($action === 'editVersion') {
            $this->action = $action;
            $this->dispatch('openVersionModal');
        } else {
            $this->action = $action;
        }
    }

    public function deleteVersion($id)
    {
        $version = ApplicationVersion::find($id);

        if ($version) {
            // ✅ If the version being deleted is the latest one
            if ($version->is_latest) {
                $previousLatest = ApplicationVersion::where('application_id', $version->application_id)
                    ->where('id', '!=', $version->id)
                    ->orderByDesc('created_at')
                    ->first();

                if ($previousLatest) {
                    $previousLatest->is_latest = true;
                    $previousLatest->save();
                }
            }

            // 🔥 Delete the version
            $version->delete();

            $this->dispatch('toastr', [
                'status' => 'success',
                'message' => 'Version deleted successfully.'
            ]);
        } else {
            $this->dispatch('toastr', [
                'status' => 'error',
                'message' => 'Version not found.'
            ]);
        }
    }


    public function render()
    {
        $versions = $this->application->versions()->orderByDesc('version')->get();

        return view('livewire.application.application-version-list', [
            'versions' => $versions,
            'application' => $this->application,
            'action' => $this->action,
            'version_id' => $this->version_id,
            'iteration' => $this->iteration,
        ]);
    }
}
