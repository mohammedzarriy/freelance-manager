<x-app-layout>
    <x-slot name="title">Edit Invoice</x-slot>

    <div style="max-width:580px;">
        <div class="card">
            <form method="POST" action="{{ route('invoices.update', $invoice) }}">
                @csrf @method('PATCH')
                <div class="form-group">
                    <label class="form-label">Project *</label>
                    <select name="project_id" class="form-control">
                        <option value="">— Select Project —</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}"
                                {{ old('project_id', $invoice->project_id) == $project->id ? 'selected' : '' }}>
                                {{ $project->title }} ({{ $project->client->name }})
                            </option>
                        @endforeach
                    </select>
                    @error('project_id')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="grid grid-2">
                    <div class="form-group">
                        <label class="form-label">Amount ($) *</label>
                        <input type="number" name="amount" step="0.01" min="0" class="form-control"
                               value="{{ old('amount', $invoice->amount) }}">
                        @error('amount')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            @foreach(['draft','sent','paid'] as $s)
                                <option value="{{ $s }}" {{ old('status', $invoice->status) == $s ? 'selected' : '' }}>
                                    {{ ucfirst($s) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Due Date</label>
                        <input type="date" name="due_date" class="form-control"
                               value="{{ old('due_date', $invoice->due_date?->format('Y-m-d')) }}">
                    </div>
                </div>
                <div class="flex gap-3 mt-4">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="{{ route('invoices.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
