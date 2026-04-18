<x-app-layout>
    <x-slot name="title">Invoices</x-slot>
    <x-slot name="actions">
        <a href="{{ route('invoices.create') }}" class="btn btn-primary">+ New Invoice</a>
    </x-slot>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Project</th>
                        <th>Client</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <td style="color:#64748b;font-size:.8rem;">INV-{{ str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <a href="{{ route('projects.show', $invoice->project) }}"
                                   style="color:#c7d2fe;text-decoration:none;">{{ $invoice->project->title }}</a>
                            </td>
                            <td style="color:#94a3b8;">{{ $invoice->project->client->name }}</td>
                            <td style="color:#4ade80;font-weight:600;">${{ number_format($invoice->amount, 2) }}</td>
                            <td><span class="badge badge-{{ $invoice->status }}">{{ ucfirst($invoice->status) }}</span></td>
                            <td style="color:#94a3b8;">{{ $invoice->due_date ? $invoice->due_date->format('M d, Y') : '—' }}</td>
                             <td class="text-right">
                                <div class="flex gap-2" style="justify-content:flex-end;">
                                     <a href="{{ route('invoices.download', $invoice) }}" class="btn btn-secondary btn-sm" title="Download PDF">
                                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    </a>
                                    @if($invoice->status == 'draft')
                                        <form action="{{ route('invoices.send', $invoice) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-primary btn-sm" title="Send to Client">
                                                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-secondary btn-sm">View</a>
                                    <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('invoices.destroy', $invoice) }}"
                                          onsubmit="return confirm('Delete this invoice?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;padding:2rem;color:#64748b;">
                                No invoices yet. <a href="{{ route('invoices.create') }}" style="color:#818cf8;">Create one →</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $invoices->links() }}</div>
    </div>
</x-app-layout>
