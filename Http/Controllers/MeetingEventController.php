<?php

namespace App\Http\Controllers;

use App\Models\MeetingEvent;

class MeetingEventController extends Controller
{
    public function index()
    {
        $meetings = MeetingEvent::all();
        return view('meetings-events', compact('meetings'));
    }
}