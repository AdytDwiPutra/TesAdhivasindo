<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Enrollment;
use App\Models\Module;
use App\Models\Schedule;
use App\Models\Score;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    public function index(Request $request)
    {
        $user = auth('api')->user();

        $leaderboard = Score::selectRaw('user_id, SUM(point) as total_point')
            ->with('user:id,name,avatar')
            ->groupBy('user_id')
            ->orderByDesc('total_point')
            ->limit(10)
            ->get()
            ->map(function ($item, $index) {
                return [
                    'rank'        => $index + 1,
                    'user'        => $item->user,
                    'total_point' => $item->total_point,
                ];
            });

        $schedules = Schedule::with(['module:id,title', 'pemateri:id,name,avatar'])
            ->where('start_time', '>=', now())
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        // ← ini yang diupdate, tambah with contents
        $modules = Module::with([
            'pemateri:id,name,avatar',
            'contents' => fn($q) =>
            $q->orderBy('order')->limit(4)
        ])
            ->withCount('contents', 'enrollments')
            ->where('is_active', true)
            ->latest()
            ->limit(6)
            ->get();

        $stats = null;
        if ($user->isAdmin()) {
            $stats = [
                'total_users'    => User::count(),
                'total_modules'  => Module::count(),
                'total_contents' => Content::count(),
                'total_peserta'  => User::where('role', 'peserta')->count(),
            ];
        }

        return response()->json([
            'success' => true,
            'data'    => [
                'user'        => $user,
                'leaderboard' => $leaderboard,
                'schedules'   => $schedules,
                'modules'     => $modules,
                'stats'       => $stats,
            ],
        ]);
    }
    
}
