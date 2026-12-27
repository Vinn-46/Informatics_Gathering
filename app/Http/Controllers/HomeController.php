<?php

namespace App\Http\Controllers;

use App\Models\Timeline;
use App\Support\RegistrationStatus;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'timelines' => Timeline::orderBy('waktu_mulai')->get(),
            'closedReason' => RegistrationStatus::closedReason(),
            'remaining' => RegistrationStatus::remaining(),
            'deadlineText' => RegistrationStatus::deadlineText(),
        ]);
    }
}