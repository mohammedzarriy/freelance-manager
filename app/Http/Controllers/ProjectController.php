<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $projects = $user->hasRole('Admin')
            ? Project::with('client', 'freelancer')->latest()->paginate(15)
            : Project::where('freelancer_id', $user->id)->with('client')->latest()->paginate(15);

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $clients = Client::orderBy('name')->get();
        return view('projects.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id'   => 'required|exists:clients,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:pending,in_progress,completed',
            'budget'      => 'nullable|numeric|min:0',
            'currency'    => 'required|string|size:3',
            'deadline'    => 'nullable|date',
        ]);

        $validated['freelancer_id'] = Auth::id();

        Project::create($validated);

        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        $this->authorizeProjectAccess($project);
        $project->load(['client', 'tasks.timeEntries', 'invoices']);
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $this->authorizeProjectAccess($project);
        $clients = Client::orderBy('name')->get();
        return view('projects.edit', compact('project', 'clients'));
    }

    public function update(Request $request, Project $project)
    {
        $this->authorizeProjectAccess($project);

        $validated = $request->validate([
            'client_id'   => 'required|exists:clients,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:pending,in_progress,completed',
            'budget'      => 'nullable|numeric|min:0',
            'currency'    => 'required|string|size:3',
            'deadline'    => 'nullable|date',
        ]);

        $project->update($validated);

        return redirect()->route('projects.show', $project)->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        $this->authorizeProjectAccess($project);
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
    }

    private function authorizeProjectAccess(Project $project): void
    {
        $user = Auth::user();
        if (!$user->hasRole('Admin') && $project->freelancer_id !== $user->id) {
            abort(403);
        }
    }
}
