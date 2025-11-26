<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class ApplicationVersionController extends Controller
{
    /**
     * Display all versions for a specific application.
     */
    public function index(Application $application)
    {
        $title = "Application Versions";
        $links = [['My Applications', route('application.index')], ['Application Versions']];

        return view('pages.application.version', compact('application', 'title', 'links'));
    }

    // You can add more like:
    // public function create(), store(), deleteVersion(), etc.
}
