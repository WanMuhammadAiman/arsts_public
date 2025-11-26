<?php

namespace App\Http\Livewire\Application;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\CourseApplication;
use App\Models\Course;
use Illuminate\Support\Collection;

class MyCourseApps extends Component
{
    public string $search = '';
    public $selectedCourse = '';
    public $typeFilter = '';
    public Collection $linkedVersions;
    public Collection $coursesForFilter;

    protected $listeners = ['versionLinked' => '$refresh'];

    public function mount()
    {
        $user = Auth::user();

        if ($user->role === 'lecturer') {
            $this->coursesForFilter = Course::where('lecturer_id', $user->id)
                ->orderBy('name')
                ->get();
        } elseif ($user->role === 'student') {
            $this->coursesForFilter = $user->enrollments()->with('course')->get()->pluck('course');
        } else {
            // Other roles: show all courses
            $this->coursesForFilter = Course::orderBy('name')->get();
        }

        $this->updateList();
    }

    public function unlink($versionId)
    {
        $deleted = CourseApplication::where('version_id', $versionId)
            ->where('linked_by', Auth::id())
            ->delete();

        session()->flash('message', $deleted ? 'Application unlinked successfully.' : 'No link found.');
        $this->updateList();
    }

    public function updateList()
    {
        $user = Auth::user();

        $query = CourseApplication::with(['applicationVersion.application', 'course'])
            ->orderByDesc('linked_at');

        if ($user->role === 'lecturer') {
            // Lecturer: show only apps linked to courses he owns
            $query->whereHas(
                'course',
                fn($q) =>
                $q->where('lecturer_id', $user->id)
            );
        } elseif ($user->role === 'student') {
            // Student: show apps linked to courses the student is enrolled in
            $enrolledCourseIds = $user->enrollments()->pluck('course_id')->toArray();

            $query->whereIn('course_id', $enrolledCourseIds);
        } else {
            // Other roles (admin/programmer) can view all linked apps
        }

        // Apply search filter
        if ($this->search) {
            $query->where(function ($q) {
                $q->whereHas('applicationVersion.application', function ($sub) {
                    $sub->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%');
                })->orWhereHas('course', function ($sub) {
                    $sub->where('name', 'like', '%' . $this->search . '%');
                });
            });
        }

        // Apply selected course filter
        if ($this->selectedCourse) {
            $query->where('course_id', $this->selectedCourse);
        }

        // Apply type filter (WebGL / 360 Video)
        $query->whereHas('applicationVersion', function ($q) {
            if ($this->typeFilter === 'webgl') {
                $q->where('type', 'webgl');
            } elseif ($this->typeFilter === '360video') {
                $q->where('type', '360video');
            }
        });

        $this->linkedVersions = $query->get();
    }



    public function updatedSearch()
    {
        $this->updateList();
    }

    public function updatedSelectedCourse()
    {
        $this->updateList();
    }

    public function updatedTypeFilter()
    {
        $this->updateList();
    }

    public function render()
    {
        return view('livewire.application.my-course-apps', [
            'linkedVersionIds' => $this->linkedVersions->pluck('version_id')->toArray(),
        ])->layout('layouts.app', [
            'title' => 'My Course Apps',
            'links' => [['My Courses', route('course.index')], ['Apps']]
        ]);
    }
}
