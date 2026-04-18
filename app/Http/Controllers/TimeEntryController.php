<?php

namespace App\Http\Controllers;

use App\Models\TimeEntry;
use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TimeEntryController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = TimeEntry::with(['task.project', 'freelancer']);

        if (!$user->hasRole('Admin')) {
            $query->where('freelancer_id', $user->id);
        }

        $timeEntries = $query->latest()->paginate(15);

        return view('time-entries.index', compact('timeEntries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'start_time' => 'required|date',
            'end_time' => 'nullable|date|after_or_equal:start_time',
            'description' => 'nullable|string',
        ]);

        $start = Carbon::parse($validated['start_time']);
        $end = $validated['end_time'] ? Carbon::parse($validated['end_time']) : null;
        
        $duration = null;
        if ($end) {
            $duration = $start->diffInMinutes($end);
        }

        TimeEntry::create([
            'task_id' => $validated['task_id'],
            'freelancer_id' => Auth::id(),
            'start_time' => $start,
            'end_time' => $end,
            'duration_minutes' => $duration,
        ]);

        return back()->with('success', 'Time entry logged successfully.');
    }

    public function destroy(TimeEntry $timeEntry)
    {
        if (!Auth::user()->hasRole('Admin') && $timeEntry->freelancer_id !== Auth::id()) {
            abort(403);
        }

        $timeEntry->delete();

        return back()->with('success', 'Time entry deleted.');
    }
}
