<x-app-layout>
    <x-slot name="title">Expenses</x-slot>
    <x-slot name="actions">
        <a href="{{ route('expenses.create') }}" class="btn btn-primary">+ Log Expense</a>
    </x-slot>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Date</th>
                        @auth @if(auth()->user()->hasRole('Admin'))<th>By</th>@endif @endauth
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                        <tr>
                            <td>
                                <span class="badge badge-in_progress">{{ $expense->category }}</span>
                            </td>
                            <td style="color:#94a3b8;">{{ $expense->description ?? '—' }}</td>
                            <td style="color:#f87171;font-weight:600;">${{ number_format($expense->amount, 2) }}</td>
                            <td style="color:#94a3b8;">{{ $expense->date->format('M d, Y') }}</td>
                            @auth
                                @if(auth()->user()->hasRole('Admin'))
                                    <td style="color:#64748b;font-size:.8rem;">{{ $expense->user->name ?? '—' }}</td>
                                @endif
                            @endauth
                            <td class="text-right">
                                <div class="flex gap-2" style="justify-content:flex-end;">
                                    <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('expenses.destroy', $expense) }}"
                                          onsubmit="return confirm('Delete this expense?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:2rem;color:#64748b;">
                                No expenses logged yet. <a href="{{ route('expenses.create') }}" style="color:#818cf8;">Log one →</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $expenses->links() }}</div>
    </div>
</x-app-layout>
