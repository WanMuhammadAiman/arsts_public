<?php

namespace App\Http\Livewire\Course;

use App\Models\Course;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\TemporaryUploadedFile;

class CourseForm extends Component
{
    use WithFileUploads;

    public $name;
    public $thumbnail_path;
    public $model_id;
    public $course = null;
    public $statusMessage = null;

    protected $listeners = [
        'getCourseId',
        'resetCourseForm' => 'onResetCourseForm',
        'populateCourseForm' => 'loadCourse',
    ];

    public function mount($model_id = null)
    {
        $this->model_id = $model_id;
        $this->statusMessage = null;

        if ($this->model_id) {
            $this->loadCourse($this->model_id);
        }
    }

    public function loadCourse($id)
    {
        $this->course = Course::find($id);

        if ($this->course) {
            $this->name = $this->course->name;
            $this->thumbnail_path = $this->course->thumbnail_path;
        } else {
            $this->resetForm();
        }
    }

    public function updatedThumbnailPath()
    {
        $this->validate([
            'thumbnail_path' => 'image|max:4096',
        ]);
    }

    public function onResetCourseForm()
    {
        if (!$this->model_id) {
            $this->resetForm();
        }
    }

    public function store()
    {
        $rules = [
            'name' => 'required|string|max:255',
        ];

        if ($this->thumbnail_path instanceof TemporaryUploadedFile) {
            $rules['thumbnail_path'] = 'image|max:4096';
        }

        $this->validate($rules);

        $thumbnailPath = $this->handleFileUpload($this->thumbnail_path, 'course-thumbnails');

        if ($this->model_id) {
            $course = Course::find($this->model_id);
        } else {
            $course = new Course();
            $course->lecturer_id = Auth::id();
        }

        $course->name = $this->name;

        if ($thumbnailPath) {
            $course->thumbnail_path = $thumbnailPath;
        }

        $course->save();

        $this->statusMessage = $this->model_id ? 'Course updated successfully.' : 'New course created successfully.';
        $this->dispatch('courseSaved');

        if (!$this->model_id) {
            $this->resetForm();
        } else {
            $this->loadCourse($this->model_id);
        }
    }

    private function handleFileUpload($file, $folder)
    {
        if ($file instanceof \Illuminate\Http\UploadedFile) {
            $filenameWithExt = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
            $fileNameToStore = $filename . '_' . time() . '.' . $extension;

            return $file->storeAs("public/{$folder}", $fileNameToStore);
        } elseif (is_string($file)) {
            return $file;
        }

        return null;
    }

    public function resetForm()
    {
        $this->name = '';
        $this->thumbnail_path = '';
        $this->statusMessage = null;
    }

    public function render()
    {
        return view('livewire.course.course-form');
    }
}
