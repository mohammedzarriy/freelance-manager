<x-app-layout>
    <x-slot name="title">Projects</x-slot>
    <x-slot name="actions">
        <a href="{{ route('projects.create') }}" class="btn btn-primary">+ New Project</a>
    </x-slot>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Client</th>
                        <th>Status</th>
                        <th>Budget</th>
                        <th>Deadline</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                        <tr>
                            <td>
                                <a href="{{ route('projects.show', $project) }}"
                                   style="color:#c7d2fe;font-weight:500;text-decoration:none;">
                                    {{ $project->title }}
                                </a>
                            </td>
                            <td style="color:#94a3b8;">{{ $project->client->name ?? '—' }}</td>
                            <td>
                                <span class="badge badge-{{ $project->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                </span>
                            </td>
                            <td style="color:#4ade80;">
                                {{ $project->budget ? $project->currency . ' ' . number_format($project->budget, 2) : '—' }}
                            </td>
                            <td style="color:#94a3b8;">
                                {{ $project->deadline ? $project->deadline->format('M d, Y') : '—' }}
                            </td>
                            <td class="text-right">
                                <div class="flex gap-2" style="justify-content:flex-end;">
                                    <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary btn-sm">View</a>
                                    <a href="{{ route('projects.edit', $project) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('projects.destroy', $project) }}"
                                          onsubmit="return confirm('Delete this project?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:2rem;color:#64748b;">
                                No projects yet. <a href="{{ route('projects.create') }}" style="color:#818cf8;">Create your first project →</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $projects->links() }}</div>
    </div>
</x-app-layout>
