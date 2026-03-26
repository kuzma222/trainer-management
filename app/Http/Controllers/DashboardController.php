<?php

namespace App\Http\Controllers;

use App\Models\Trainer;
use App\Models\TimeLog;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTrainers = Trainer::count();
        $activeTrainers = Trainer::where('status', 'active')->count();

        $totalHours = 0.0;
        foreach (TimeLog::all() as $log) {
            $totalHours += $log->hours_worked;
        }

        $since = now()->subDays(7)->toDateString();
        $recentHours = 0.0;
        foreach (TimeLog::where('date', '>=', $since)->get() as $log) {
            $recentHours += $log->hours_worked;
        }

        return view('dashboard', [
            'totalTrainers' => $totalTrainers,
            'activeTrainers' => $activeTrainers,
            'totalHours' => $totalHours,
            'recentHours' => $recentHours,
        ]);
    }
}

