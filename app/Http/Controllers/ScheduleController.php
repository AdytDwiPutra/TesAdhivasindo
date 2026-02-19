<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $schedules = Schedule::with(['module:id,title', 'pemateri:id,name,avatar'])
            ->orderBy('start_time')
            ->get();

        return response()->json(['success' => true, 'data' => $schedules]);
    }
}