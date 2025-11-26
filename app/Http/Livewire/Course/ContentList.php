<?php

namespace App\Http\Livewire\Course;

use Livewire\Component;
use App\Models\Content;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ContentList extends Component
{
    public $course;
    public $action;
    public $model_id;
    public $iteration = 0;

    protected $listeners = [
        'contentUpdated' => '$refresh',
    ];

    public function deleteContent($id)
    {
        $content = Content::find($id);
        if ($content) {
            if ($content->file_path) {
                Storage::delete($content->file_path);
            }
            $content->delete();
            session()->flash('message', 'Resource deleted successfully.');
        }
    }

    public function mount($course)
    {
        $this->course = \App\Models\Course::findOrFail($course);
    }

    public function createNewContent()
    {
        $this->model_id = null;
        $this->action = 'createContent';
        $this->iteration++;
        $this->dispatch('resetContentForm');
        $this->dispatch('openContentModal');
    }

    public function selectItem($modelid, $action)
    {
        $this->model_id = $modelid;

        if ($action === 'editContent') {
            $this->action = 'editContent';
            $this->iteration++;
            $this->dispatch('openContentModal');
        } else {
            $this->action = $action;
        }
    }

    public function render()
    {
        $contents = Content::where('course_id', $this->course->id)
            ->orderByDesc('created_at')
            ->get();

        $title = 'Course Contents';
        $links = [
            ['My Courses', route('course.index')],
            [$this->course->name]
        ];

        return view('livewire.course.content-list', [
            'contents' => $contents,
        ])->layout('layouts.app', compact('title', 'links'));
    }
}
