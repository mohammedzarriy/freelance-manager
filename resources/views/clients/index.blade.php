<x-app-layout>
    <x-slot name="title">Clients</x-slot>
    <x-slot name="actions">
        <a href="{{ route('clients.create') }}" class="btn btn-primary">+ New Client</a>
    </x-slot>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Company</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Projects</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                        <tr>
                            <td>
                                <a href="{{ route('clients.show', $client) }}"
                                   style="color:#c7d2fe;font-weight:500;text-decoration:none;">
                                    {{ $client->name }}
                                </a>
                            </td>
                            <td>{{ $client->company ?? '—' }}</td>
                            <td>{{ $client->email ?? '—' }}</td>
                            <td>{{ $client->phone ?? '—' }}</td>
                            <td>
                                <span class="badge badge-in_progress">{{ $client->projects_count }}</span>
                            </td>
                             <td class="text-right">
                                <div class="flex gap-2" style="justify-content:flex-end;">
                                    <a href="{{ $client->portal_url }}" target="_blank" class="btn btn-secondary btn-sm" title="{{ __('Open Portal') }}">
                                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                        {{ __('Portal') }}
                                    </a>
                                    <a href="{{ route('clients.edit', $client) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('clients.destroy', $client) }}"
                                          onsubmit="return confirm('Delete this client?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:2rem;color:#64748b;">
                                No clients yet. <a href="{{ route('clients.create') }}" style="color:#818cf8;">Add your first client →</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $clients->links() }}</div>
    </div>
</x-app-layout>
