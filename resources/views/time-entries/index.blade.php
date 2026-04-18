<x-app-layout>
    <x-slot name="title">Time Tracking</x-slot>
    <x-slot name="actions">
        <button onclick="document.getElementById('log-time-modal').classList.toggle('hidden')" class="btn btn-primary">+ Log Time</button>
    </x-slot>

    <!-- Log Time Form (Simple inline for now) -->
    <div id="log-time-modal" class="hidden mb-6">
        <div class="card">
            <h3 class="font-semibold mb-4" style="color:#818cf8;">Log New Time Entry</h3>
            <form action="{{ route('time-entries.store') }}" method="POST">
                @csrf
                <div class="grid grid-3">
                    <div class="form-group">
                        <label class="form-label">Task *</label>
                        <select name="task_id" class="form-control" required>
                            <option value="">Select Task</option>
                            @foreach(\App\Models\Task::with('project')->get() as $task)
                                <option value="{{ $task->id }}">{{ $task->project->title }} - {{ $task->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Start Time *</label>
                        <input type="datetime-local" name="start_time" class="form-control" required value="{{ now()->format('Y-m-d\TH:i') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">End Time</label>
                        <input type="datetime-local" name="end_time" class="form-control">
                    </div>
                </div>
                <div class="flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">Save Entry</button>
                    <button type="button" onclick="document.getElementById('log-time-modal').classList.add('hidden')" class="btn btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Project / Task</th>
                        <th>Freelancer</th>
                        <th>Duration</th>
                        <th>Start - End</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($timeEntries as $entry)
                        <tr>
                            <td>{{ $entry->start_time->format('M d, Y') }}</td>
                            <td>
                                <div style="font-weight:500; color:#e2e8f0;">{{ $entry->task->project->title }}</div>
                                <div style="font-size:0.75rem; color:#64748b;">{{ $entry->task->title }}</div>
                            </td>
                            <td>{{ $entry->freelancer->name }}</td>
                            <td>
                                @if($entry->duration_minutes)
                                    <span class="badge badge-in_progress">
                                        {{ floor($entry->duration_minutes / 60) }}h {{ $entry->duration_minutes % 60 }}m
                                    </span>
                                @else
                                    <span class="badge badge-pending">Running...</span>
                                @endif
                            </td>
                            <td class="text-xs text-muted">
                                {{ $entry->start_time->format('H:i') }} - {{ $entry->end_time ? $entry->end_time->format('H:i') : '...' }}
                            </td>
                            <td class="text-right">
                                <form action="{{ route('time-entries.destroy', $entry) }}" method="POST" onsubmit="return confirm('Delete this entry?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:2rem; color:#64748b;">No time entries found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $timeEntries->links() }}
        </div>
    </div>
</x-app-layout>
