<?php

namespace App\Http\Controllers;

use App\Models\Timeline;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'timelines' => Timeline::orderBy('waktu_mulai')->get(),
        ]);
    }
}