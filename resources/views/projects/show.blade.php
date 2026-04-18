<x-app-layout>
    <x-slot name="title">{{ $project->title }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('projects.edit', $project) }}" class="btn btn-secondary">Edit Project</a>
    </x-slot>

    <!-- Overview -->
    <div class="grid grid-3 mb-6">
        <div class="stat-card">
            <div class="stat-label">Status</div>
            <div style="margin-top:.5rem;">
                <span class="badge badge-{{ $project->status }}" style="font-size:.9rem;padding:.4rem 1rem;">
                    {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                </span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Budget</div>
            <div class="stat-value" style="color:#4ade80;">
                {{ $project->budget ? '$'.number_format($project->budget, 2) : 'N/A' }}
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Deadline</div>
            <div class="stat-value" style="font-size:1.4rem;">
                {{ $project->deadline ? $project->deadline->format('M d, Y') : 'No deadline' }}
            </div>
            @if($project->deadline && $project->deadline->isPast() && $project->status !== 'completed')
                <div class="text-xs" style="color:#f87171;margin-top:.4rem;">⚠ Overdue</div>
            @endif
        </div>
    </div>

    <div class="grid grid-2 mb-6">
        <!-- Project Details -->
        <div class="card">
            <h3 class="font-semibold mb-4" style="color:#818cf8;">Details</h3>
            <div style="display:flex;flex-direction:column;gap:.65rem;">
                <div><span class="text-xs text-muted">Client</span>
                    <p style="color:#e2e8f0;margin-top:.15rem;">
                        <a href="{{ route('clients.show', $project->client) }}" style="color:#c7d2fe;text-decoration:none;">
                            {{ $project->client->name }}
                        </a>
                    </p>
                </div>
                @if($project->description)
                    <div><span class="text-xs text-muted">Description</span>
                        <p style="color:#94a3b8;font-size:.875rem;margin-top:.15rem;">{{ $project->description }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Invoices Summary -->
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold" style="color:#818cf8;">Invoices</h3>
                <a href="{{ route('invoices.create') }}?project_id={{ $project->id }}" class="btn btn-secondary btn-sm">+ Invoice</a>
            </div>
            @forelse($project->invoices as $invoice)
                <div style="display:flex;align-items:center;justify-content:space-between;padding:.6rem 0;border-bottom:1px solid rgba(99,102,241,.08);">
                    <div>
                        <p style="color:#e2e8f0;font-size:.875rem;">${{ number_format($invoice->amount, 2) }}</p>
                        <p class="text-xs text-muted">{{ $invoice->due_date ? $invoice->due_date->format('M d, Y') : 'No due date' }}</p>
                    </div>
                    <span class="badge badge-{{ $invoice->status }}">{{ ucfirst($invoice->status) }}</span>
                </div>
            @empty
                <p class="text-sm text-muted">No invoices yet.</p>
            @endforelse
        </div>
    </div>

    <!-- Tasks -->
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold" style="color:#e2e8f0;">Tasks</h3>
            <button onclick="document.getElementById('add-task-form').classList.toggle('hidden')"
                    class="btn btn-primary btn-sm">+ Add Task</button>
        </div>

        <!-- Add Task Form -->
        <div id="add-task-form" class="hidden" style="background:rgba(99,102,241,.07);border-radius:12px;padding:1.25rem;margin-bottom:1.25rem;">
            <form method="POST" action="{{ route('projects.tasks.store', $project) }}">
                @csrf
                <div class="grid grid-2">
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Task Title *</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Design homepage mockup">
                        @error('title')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="todo">To Do</option>
                            <option value="in_progress">In Progress</option>
                            <option value="done">Done</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <input type="text" name="description" class="form-control" placeholder="Optional notes">
                    </div>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">Add Task</button>
                    <button type="button" onclick="document.getElementById('add-task-form').classList.add('hidden')"
                            class="btn btn-secondary btn-sm">Cancel</button>
                </div>
            </form>
        </div>

        <!-- Tasks List -->
        @forelse($project->tasks as $task)
            <div style="display:flex;align-items:center;justify-content:space-between;
                        padding:.9rem;border-radius:10px;margin-bottom:.5rem;
                        background:rgba(99,102,241,.04);border:1px solid rgba(99,102,241,.08);">
                <div style="flex:1;">
                    <div style="display:flex;align-items:center;gap:.75rem;">
                        <span class="badge badge-{{ $task->status }}">{{ ucfirst(str_replace('_',' ',$task->status)) }}</span>
                        <span style="color:#e2e8f0;font-size:.9rem;font-weight:500;">{{ $task->title }}</span>
                    </div>
                    @if($task->description)
                        <p class="text-xs text-muted" style="margin-top:.35rem;padding-left:.1rem;">{{ $task->description }}</p>
                    @endif
                </div>
                <div class="flex gap-2">
                    <!-- Quick status update -->
                    <form method="POST" action="{{ route('tasks.update', $task) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="title" value="{{ $task->title }}">
                        <input type="hidden" name="description" value="{{ $task->description }}">
                        <select name="status" onchange="this.form.submit()" class="form-control btn-sm"
                                style="padding:.3rem .6rem;font-size:.75rem;width:auto;cursor:pointer;">
                            <option value="todo"        {{ $task->status=='todo'        ? 'selected':'' }}>To Do</option>
                            <option value="in_progress" {{ $task->status=='in_progress' ? 'selected':'' }}>In Progress</option>
                            <option value="done"        {{ $task->status=='done'        ? 'selected':'' }}>Done</option>
                        </select>
                    </form>
                    <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                          onsubmit="return confirm('Delete task?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">✕</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-sm text-muted" style="text-align:center;padding:1.5rem 0;">No tasks yet. Add one above.</p>
        @endforelse
    </div>

    <script>
        // Auto-open add-task form if there was a validation error
        @if($errors->has('title'))
            document.getElementById('add-task-form').classList.remove('hidden');
        @endif
    </script>
</x-app-layout>
