<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "My Courses";
        $links[] = [$title];

        return view('pages.course.index')->with(compact('title', 'links'));
    }
}
