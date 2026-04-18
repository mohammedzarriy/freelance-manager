<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $this->authorizeProjectAccess($project);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:todo,in_progress,done',
        ]);

        $validated['project_id'] = $project->id;
        Task::create($validated);

        return back()->with('success', 'Task added successfully.');
    }

    public function update(Request $request, Task $task)
    {
        $this->authorizeProjectAccess($task->project);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:todo,in_progress,done',
        ]);

        $task->update($validated);

        return back()->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $this->authorizeProjectAccess($task->project);
        $task->delete();

        return back()->with('success', 'Task deleted successfully.');
    }

    private function authorizeProjectAccess(Project $project): void
    {
        $user = Auth::user();
        if (!$user->hasRole('Admin') && $project->freelancer_id !== $user->id) {
            abort(403);
        }
    }
}
