<?php

namespace App\Http\Livewire\Course;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Content;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ContentForm extends Component
{
    use WithFileUploads;

    public $courseId;
    public $contentId;
    public $title;
    public $instruction;
    public $file;

    protected $listeners = ['editContent' => 'loadContent'];

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'instruction' => 'nullable|string',
            'file' => $this->contentId ? 'nullable|file|max:20480' : 'required|file|max:20480',
        ];
    }
    public function mount($courseId, $contentId = null)
    {
        $this->courseId = $courseId;
        $this->contentId = $contentId;

        if ($this->contentId) {
            $this->loadContent($this->contentId);
        }
    }


    public function loadContent($id)
    {
        $content = Content::findOrFail($id);
        $this->contentId = $id;
        $this->title = $content->title;
        $this->instruction = $content->instruction;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'course_id' => $this->courseId,
            'title' => $this->title,
            'instruction' => $this->instruction,
            'created_by' => Auth::id(),
        ];

        if ($this->file) {
            $originalName = $this->file->getClientOriginalName();
            $extension = $this->file->getClientOriginalExtension();
            $fileName = pathinfo($originalName, PATHINFO_FILENAME) . '_' . time() . '.' . $extension;
            $path = $this->file->storeAs('public/course_contents', $fileName);

            $data['file_path'] = $path;
            $data['file_name'] = $originalName;
            $data['file_type'] = $extension;
        }

        Content::updateOrCreate(['id' => $this->contentId], $data);

        $this->reset(['title', 'instruction', 'file', 'contentId']);
        session()->flash('message', $this->contentId ? 'Resource updated successfully.' : 'Resource created successfully.');
        $this->dispatch('contentUpdated');
        $this->dispatch('closeContentModal');
    }

    public function render()
    {
        return view('livewire.course.content-form');
    }
}
