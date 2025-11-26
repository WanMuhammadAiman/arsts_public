<?php

namespace App\Http\Livewire\Course;

use App\Models\Enrollment;
use App\Models\User;
use Livewire\Component;

class EnrolledStudentsList extends Component
{
    public $courseId;
    public $students = [];

    protected $listeners = ['studentEnrolled' => 'loadStudents', 'updateCourseId' => 'setCourseId'];

    public function mount($courseId)
    {
        $this->courseId = $courseId;
        $this->loadStudents();
    }

    public function updateCourseId($id)
    {
        $this->courseId = $id;
        $this->loadStudents();
    }
    public function loadStudents()
    {
        $this->students = Enrollment::where('course_id', $this->courseId)
            ->with('student')
            ->get();
    }

    public function remove($studentId)
    {
        Enrollment::where('course_id', $this->courseId)
            ->where('student_id', $studentId)
            ->delete();

        $this->loadStudents();
        $this->dispatch('studentRemoved'); // 🔥 emit event for dropdown to refresh
        $this->dispatch('refreshEnrollment');
        session()->flash('message', 'Student removed from course.');
    }

    public function render()
    {
        return view('livewire.course.enrolled-students-list');
    }
}
