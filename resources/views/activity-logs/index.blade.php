<x-app-layout>
    <x-slot name="title">{{ __('Activity Log') }}</x-slot>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('User') }}</th>
                        <th>{{ __('Action') }}</th>
                        <th>{{ __('Target') }}</th>
                        <th>{{ __('Changes') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $activity)
                        <tr>
                            <td class="text-muted" style="font-size:0.85rem;">{{ $activity->created_at->format('M d, H:i') }}</td>
                            <td>
                                <div style="font-weight:600;">{{ $activity->causer->name ?? 'System' }}</div>
                                <div style="font-size:0.7rem; color:var(--text-muted);">{{ $activity->causer->email ?? '' }}</div>
                            </td>
                            <td>
                                <span class="badge" style="text-transform:uppercase; font-size:0.65rem;">
                                    {{ $activity->description }}
                                </span>
                            </td>
                            <td>
                                @if($activity->subject)
                                    <div style="font-weight:500;">{{ class_basename($activity->subject_type) }}</div>
                                    <div style="font-size:0.7rem; color:var(--text-muted);">ID: {{ $activity->subject_id }}</div>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if(isset($activity->changes['attributes']))
                                    <div style="font-size:0.75rem; color:#a78bfa;">
                                        @foreach($activity->changes['attributes'] as $key => $value)
                                            <div><strong>{{ $key }}:</strong> {{ is_array($value) ? json_encode($value) : $value }}</div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; padding:3rem; color:var(--text-muted);">
                                No activity recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $activities->links() }}
        </div>
    </div>
</x-app-layout>
