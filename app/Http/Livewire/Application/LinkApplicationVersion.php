<?php

namespace App\Http\Livewire\Application;

use App\Models\Course;
use App\Models\CourseApplication;
use App\Models\ApplicationVersion;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Illuminate\Support\Carbon;

class LinkApplicationVersion extends Component
{
    public $version;
    public $courses;
    public $selectedCourseId;
    public $statusMessage;

    protected $rules = [
        'selectedCourseId' => 'required|exists:courses,id'
    ];

    public function mount(ApplicationVersion $version)
    {
        $this->version = $version;

        if (Auth::user()->role === 'admin') {
            // Admin boleh pilih mana-mana course dalam sistem yang belum ada link ke app ni
            $this->courses = Course::whereDoesntHave('linkedApplications', function ($query) {
                $query->where('application_id', $this->version->application_id);
            })
                ->get();
        } else {
            // Lecturer hanya boleh pilih course dia sendiri
            $this->courses = Course::where('lecturer_id', Auth::id())
                ->whereDoesntHave('linkedApplications', function ($query) {
                    $query->where('application_id', $this->version->application_id);
                })
                ->get();
        }
    }

    public function linkVersion()
    {
        $this->validate();

        // Check if this app already linked to selected course
        $alreadyLinked = CourseApplication::where('course_id', $this->selectedCourseId)
            ->where('application_id', $this->version->application_id)
            ->exists();

        if ($alreadyLinked) {
            $this->dispatch('toastr', [
                'status' => 'error',
                'message' => 'This application is already linked to the selected course.'
            ]);
            return;
        }

        // Proceed with linking
        CourseApplication::create([
            'course_id' => $this->selectedCourseId,
            'application_id' => $this->version->application_id,
            'version_id' => $this->version->id,
            'linked_by' => Auth::id(),
            'linked_at' => now(),
        ]);

        $this->statusMessage = 'Successfully linked version to course.';

        $this->dispatch('toastr', [
            'status' => 'success',
            'message' => 'Application version linked successfully.'
        ]);
        $this->dispatch('versionLinked');
        $this->dispatch('closeLinkModal');
        $this->reset('selectedCourseId');
    }


    public function updatedSelectedCourseId($value)
    {
        logger("Selected course changed to: " . $value);
        $this->selectedCourseId = (int) $value;
    }
    public function render()
    {
        return view('livewire.application.link-application-version');
    }
}
