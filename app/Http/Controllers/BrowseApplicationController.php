<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BrowseApplicationController extends Controller
{
    public function index()
    {
        $title = "Browse Applications";
        $links[] = [$title];

        return view('pages.application.browse')->with(compact('title', 'links'));
    }
}
