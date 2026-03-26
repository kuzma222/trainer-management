<?php

namespace App\Http\Controllers;

use App\Http\Requests\TimeLogStoreRequest;
use App\Http\Requests\TimeLogUpdateRequest;
use App\Models\TimeLog;
use App\Models\Trainer;
use Illuminate\Http\Request;

class TimeLogController extends Controller
{
    public function index(Request $request, Trainer $trainer)
    {
        $query = $trainer->timeLogs();

        $q = $request->string('q')->toString();
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('notes', 'like', "%{$q}%")
                    ->orWhere('date', 'like', "%{$q}%");
            });
        }

        $timeLogs = $query
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $totalHours = 0.0;
        foreach ($trainer->timeLogs()->get() as $log) {
            $totalHours += $log->hours_worked;
        }

        return view('time_logs.index', [
            'trainer' => $trainer->load('role'),
            'timeLogs' => $timeLogs,
            'totalHours' => $totalHours,
            'filters' => $request->only(['q']),
        ]);
    }

    public function create(Trainer $trainer)
    {
        return view('time_logs.create', [
            'trainer' => $trainer->load('role'),
        ]);
    }

    public function store(TimeLogStoreRequest $request, Trainer $trainer)
    {
        $trainer->timeLogs()->create($request->validated());

        return redirect()
            ->route('trainers.time-logs.index', $trainer)
            ->with('success', 'Time log added.');
    }

    public function edit(TimeLog $timeLog)
    {
        return view('time_logs.edit', [
            'timeLog' => $timeLog->load('trainer.role'),
        ]);
    }

    public function update(TimeLogUpdateRequest $request, TimeLog $timeLog)
    {
        $timeLog->update($request->validated());

        return redirect()
            ->route('trainers.time-logs.index', $timeLog->trainer_id)
            ->with('success', 'Time log updated.');
    }

    public function destroy(TimeLog $timeLog)
    {
        $trainerId = $timeLog->trainer_id;
        $timeLog->delete();

        return redirect()
            ->route('trainers.time-logs.index', $trainerId)
            ->with('success', 'Time log deleted.');
    }
}

