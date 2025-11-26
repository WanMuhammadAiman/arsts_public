<?php

namespace App\Http\Livewire\Course;

use App\Models\Course;
use App\Models\User;
use App\Models\Enrollment;
use Livewire\Component;

class EnrollStudents extends Component
{
    public $courseId;
    public $selectedStudentId;
    public $students = [];

    protected $listeners = [
        'studentRemoved' => 'handleStudentRemoval'
    ];

    public function mount($courseId)
    {
        $this->courseId = $courseId;
        $this->loadAvailableStudents();
    }
    public function handleStudentRemoval()
    {
        $this->reset('selectedStudentId'); // more stable than manually ''
        $this->loadAvailableStudents();
    }
    public function loadAvailableStudents()
    {
        $this->students = User::where('role', 'student')
            ->whereDoesntHave('enrollments', function ($query) {
                $query->where('course_id', $this->courseId);
            })
            ->orderBy('name')
            ->get();
    }

    protected $rules = [
        'selectedStudentId' => 'required|exists:users,id',
    ];

    protected $messages = [
        'selectedStudentId.exists' => 'Selected student not found.',
    ];

    public function enroll()
    {
        $this->validate();

        $user = User::find($this->selectedStudentId);

        if (!$user || $user->role !== 'student') {
            $this->addError('selectedStudentId', 'Invalid student selected.');
            return;
        }

        $exists = Enrollment::where('student_id', $user->id)
            ->where('course_id', $this->courseId)
            ->exists();

        if ($exists) {
            $this->addError('selectedStudentId', 'This student is already enrolled.');
            return;
        }

        Enrollment::create([
            'student_id' => $user->id,
            'course_id' => $this->courseId,
        ]);

        $this->reset('selectedStudentId'); // reset selection (cleanly)
        $this->loadAvailableStudents();    // update dropdown list
        $this->dispatch('studentEnrolled'); // update list below
        $this->dispatch('refreshEnrollment');
        session()->flash('message', 'Student enrolled successfully.');
    }


    public function render()
    {
        return view('livewire.course.enroll-students');
    }
}
