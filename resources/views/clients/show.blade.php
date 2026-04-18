<x-app-layout>
    <x-slot name="title">{{ $client->name }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('clients.edit', $client) }}" class="btn btn-secondary">Edit</a>
    </x-slot>

    <!-- Client Info -->
    <div class="grid grid-2 mb-6">
        <div class="card">
            <h3 class="font-semibold mb-4" style="color:#818cf8;">Client Information</h3>
            <div style="display:flex;flex-direction:column;gap:.75rem;">
                @if($client->company)
                    <div><span class="text-xs text-muted">Company</span><p style="color:#e2e8f0;">{{ $client->company }}</p></div>
                @endif
                @if($client->email)
                    <div><span class="text-xs text-muted">Email</span><p style="color:#e2e8f0;">{{ $client->email }}</p></div>
                @endif
                @if($client->phone)
                    <div><span class="text-xs text-muted">Phone</span><p style="color:#e2e8f0;">{{ $client->phone }}</p></div>
                @endif
                @if($client->notes)
                    <div><span class="text-xs text-muted">Notes</span><p style="color:#94a3b8;font-size:.875rem;">{{ $client->notes }}</p></div>
                @endif
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Projects</div>
            <div class="stat-value">{{ $client->projects->count() }}</div>
            <div class="text-xs text-muted mt-4">
                Total billed: ${{ number_format($client->projects->flatMap->invoices->where('status','paid')->sum('amount'), 2) }}
            </div>
        </div>
    </div>

    <!-- Projects list -->
    <div class="card">
        <h3 class="font-semibold mb-4" style="color:#e2e8f0;">Projects</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Title</th><th>Status</th><th>Budget</th><th>Deadline</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($client->projects as $project)
                        <tr>
                            <td><a href="{{ route('projects.show', $project) }}" style="color:#c7d2fe;text-decoration:none;">{{ $project->title }}</a></td>
                            <td><span class="badge badge-{{ $project->status }}">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</span></td>
                            <td>{{ $project->budget ? '$'.number_format($project->budget,2) : '—' }}</td>
                            <td>{{ $project->deadline ? $project->deadline->format('M d, Y') : '—' }}</td>
                            <td><a href="{{ route('projects.show', $project) }}" class="btn btn-secondary btn-sm">View</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align:center;color:#64748b;padding:1.5rem;">No projects for this client.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
