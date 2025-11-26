<?php

namespace App\Http\Livewire\Course;

use App\Models\Course;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MyCourse extends Component
{
    public $course;
    public $action;
    public $model_id;
    public $iteration = 0;
    public $currentCourseId = null;
    public $refreshKey = 0;
    public function mount()
    {
        $this->currentCourseId = null;
    }


    protected $listeners = [
        'getCourseId',
        'courseSaved' => '$refresh',
        'refreshEnrollment' => 'refresh',
    ];

    public function refresh()
    {
        $this->refreshKey = now()->timestamp;
    }
    public function createNewCourse()
    {
        $this->model_id = null;
        $this->action = 'createCourse';
        $this->course = null;
        $this->iteration++;
        $this->dispatch('resetCourseForm');
        $this->dispatch('openCourseModal');
    }

    public function selectItem($modelid, $action)
    {
        $this->course = Course::find($modelid);
        $this->model_id = $modelid;

        if ($action === 'editCourse') {
            $this->action = 'editCourse';
            $this->dispatch('openCourseModal');
        } else {
            $this->action = $action;
        }
    }

    public function deleteCourse($id)
    {
        $course = Course::find($id);

        if ($course) {
            // Optional: delete linked course_applications if needed
            $course->linkedApplications()->delete();
            $course->delete();

            session()->flash('message', 'Course deleted successfully.');
            $this->dispatch('toastr', ['status' => 'success', 'message' => 'Course deleted successfully.']);
        } else {
            session()->flash('error', 'Course not found.');
            $this->dispatch('toastr', ['status' => 'error', 'message' => 'Course not found.']);
        }
    }

    public function getCourseId($id)
    {
        $this->course = Course::find($id);
        $this->model_id = $id;
        $this->dispatch('populateCourseForm', $this->course);
    }

    public function openEnrollModal($courseId)
    {
        $this->currentCourseId = $courseId;
        $this->refresh(); // ✅ force re-key to remount modal child components
        $this->dispatch('openEnrollModal');
    }

    public function render()
    {
        $user = Auth::user();

        if ($user->role === 'student') {
            $courses = Course::whereHas('enrollments', function ($query) use ($user) {
                $query->where('student_id', $user->id);
            })
                ->withCount(['linkedApplications', 'enrollments'])
                ->with('lecturer')
                ->latest()
                ->get();
        } elseif ($user->role === 'admin') {
            // Admin sees all courses
            $courses = Course::withCount(['linkedApplications', 'enrollments'])
                ->with('lecturer')
                ->latest()
                ->get();
        } else {
            // Lecturer sees their own courses
            $courses = Course::withCount(['linkedApplications', 'enrollments'])
                ->with('lecturer')
                ->where('lecturer_id', $user->id)
                ->latest()
                ->get();
        }

        return view('livewire.course.my-course', compact('courses'));
    }
}
