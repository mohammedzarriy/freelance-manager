<x-app-layout>
    <x-slot name="title">Edit — {{ $project->title }}</x-slot>

    <div style="max-width:700px;">
        <div class="card">
            <form method="POST" action="{{ route('projects.update', $project) }}">
                @csrf @method('PATCH')
                <div class="grid grid-2">
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Project Title *</label>
                        <input type="text" name="title" class="form-control"
                               value="{{ old('title', $project->title) }}">
                        @error('title')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Client *</label>
                        <select name="client_id" class="form-control">
                            <option value="">— Select Client —</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}"
                                    {{ old('client_id', $project->client_id) == $client->id ? 'selected' : '' }}>
                                    {{ $client->name }} {{ $client->company ? '('.$client->company.')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('client_id')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            @foreach(['pending','in_progress','completed'] as $s)
                                <option value="{{ $s }}" {{ old('status', $project->status) == $s ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_',' ',$s)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Budget ($)</label>
                        <input type="number" name="budget" step="0.01" min="0" class="form-control"
                               value="{{ old('budget', $project->budget) }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Deadline</label>
                        <input type="date" name="deadline" class="form-control"
                               value="{{ old('deadline', $project->deadline?->format('Y-m-d')) }}">
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control">{{ old('description', $project->description) }}</textarea>
                    </div>
                </div>
                <div class="flex gap-3 mt-4">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
