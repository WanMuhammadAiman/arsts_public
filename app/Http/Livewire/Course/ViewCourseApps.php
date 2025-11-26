<?php

namespace App\Http\Livewire\Course;

use App\Models\Course;
use App\Models\CourseApplication;
use App\Models\ApplicationVersion;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class ViewCourseApps extends Component
{
    public Course $course;
    public $selectedVersion;

    protected $listeners = ['applicationUnlinked' => '$refresh'];

    public function mount(Course $course)
    {
        $this->course = $course;
    }

    public function unlink($versionId)
    {
        $deleted = CourseApplication::where('course_id', $this->course->id)
            ->where('version_id', $versionId)
            ->where('linked_by', Auth::id())
            ->delete();

        $this->dispatch('toastr', [
            'status' => $deleted ? 'success' : 'error',
            'message' => $deleted ? 'Unlinked successfully.' : 'No link found.'
        ]);

        $this->dispatch('applicationUnlinked');
    }

    public function render()
    {
        $linkedApps = CourseApplication::with(['applicationVersion.application'])
            ->where('course_id', $this->course->id)
            ->orderByDesc('linked_at')
            ->get();

        $latestVersion = $linkedApps->first()?->applicationVersion;

        $linkedVersionIds = CourseApplication::where('linked_by', Auth::id())
            ->pluck('version_id')
            ->toArray();

        $title = 'Linked Applications';
        $links = [
            ['My Courses', route('course.index')],
            ['Applications']
        ];

        return view('livewire.course.view-course-apps', [
            'linkedApps' => $linkedApps,
            'latestVersion' => $latestVersion,
            'linkedVersionIds' => $linkedVersionIds,
        ])->layout('layouts.app', compact('title', 'links'));
    }
}
