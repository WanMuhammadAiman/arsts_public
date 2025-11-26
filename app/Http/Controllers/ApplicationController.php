<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\ApplicationVersion;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "My Applications";
        $links[] = array($title);

        return view('pages.application.index')->with(compact('title', 'links'));
    }

    public function preview(Application $application)
    {
        $latestVersion = $application->versions()->where('is_latest', true)->first();

        if (!$latestVersion || !$latestVersion->video360_path) {
            abort(404, '360° video not available.');
        }

        return view('pages.application.preview360', [
            'videoPath' => Storage::url($latestVersion->video360_path),
            'title' => $application->name,
        ]);
    }
    public function preview360Version(ApplicationVersion $version)
    {
        if (!$version->video360_path) {
            abort(404, '360° video not available.');
        }

        return view('pages.application.preview360', [
            'videoPath' => Storage::url($version->video360_path),
            'title' => $version->application->name . ' v' . $version->version,
        ]);
    }
    
}
