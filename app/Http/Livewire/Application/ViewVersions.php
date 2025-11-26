<?php

namespace App\Http\Livewire\Application;

use App\Models\Application;
use App\Models\ApplicationVersion;
use Livewire\Component;

class ViewVersions extends Component
{
    public Application $application;
    public $selectedVersion;
    protected $listeners = ['versionLinked' => '$refresh'];

    public function mount(Application $application)
    {
        $this->application = $application;
    }
    public function linkVersion($versionId)
    {
        $this->selectedVersion = ApplicationVersion::find($versionId);

        if ($this->selectedVersion) {
            $this->dispatch('openLinkModal');
        } else {
            $this->dispatch('toastr', [
                'status' => 'error',
                'message' => 'Version not found.'
            ]);
        }
    }

    public function unlinkVersion($versionId, $courseId)
    {
        $deleted = \App\Models\CourseApplication::where('version_id', $versionId)
            ->where('course_id', $courseId)
            ->where('linked_by', auth()->id())
            ->delete();

        $this->dispatch('toastr', [
            'status' => $deleted ? 'success' : 'error',
            'message' => $deleted ? 'Unlinked successfully.' : 'No link found.'
        ]);
    }
    public function render()
{
    $versions = $this->application->versions()
        ->with(['linkedCourses.course'])
        ->latest('version')
        ->get();

    $latestVersion = $versions->first(); // or filter `is_latest` if needed

    $linkedVersionIds = \App\Models\CourseApplication::where('linked_by', auth()->id())
        ->pluck('version_id')
        ->toArray();

    return view('livewire.application.view-versions', [
        'versions' => $versions,
        'application' => $this->application,
        'linkedVersionIds' => $linkedVersionIds,
        'latestVersion' => $latestVersion,
    ])->layout('layouts.app', [
        'title' => 'Application Versions',
        'links' => [
            ['Browse Applications', route('applications.browse')],
            ['Versions']
        ],
    ]);
}
}
