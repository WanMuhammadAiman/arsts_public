<?php

namespace App\Http\Livewire\Application;

use App\Models\Application;
use Livewire\Component;

class BrowseApplication extends Component
{
    public $applications;
    public $search = '';
    public $typeFilter = '';

    public function render()
    {
        $this->applications = Application::with(['creator', 'versions' => function ($query) {
            $query->latest('created_at');
        }])
        ->where(function ($query) {
            $query->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
        })
        ->whereHas('versions', function ($query) {
            if ($this->typeFilter === 'webgl') {
                $query->where('type', 'webgl');
            } elseif ($this->typeFilter === '360video') {
                $query->where('type', '360video');
            }
        })
        ->latest()
        ->get();

        return view('livewire.application.browse-application', [
            'applications' => $this->applications,
        ]);
    }
}
