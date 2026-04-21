<x-app-layout>
    <x-slot name="title">New Project</x-slot>

    <div style="max-width:700px;">
        <div class="card">
            <form method="POST" action="{{ route('projects.store') }}">
                @csrf
                <div class="grid grid-2">
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Project Title *</label>
                        <input type="text" name="title" class="form-control"
                               value="{{ old('title') }}" placeholder="e.g. E-commerce Website Redesign">
                        @error('title')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Client *</label>
                        <select name="client_id" class="form-control">
                            <option value="">— Select Client —</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                    {{ $client->name }} {{ $client->company ? '('.$client->company.')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('client_id')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="pending"     {{ old('status') == 'pending'     ? 'selected' : '' }}>Pending</option>
                            <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="completed"   {{ old('status') == 'completed'   ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ __('Budget') }}</label>
                        <div style="display: flex; gap: 0.5rem;">
                            <input type="number" name="budget" step="0.01" min="0" class="form-control"
                                   value="{{ old('budget') }}" placeholder="0.00" style="flex: 1;">
                            <select name="currency" class="form-control" style="width: 100px;">
                                <option value="USD" {{ old('currency') == 'USD' ? 'selected' : '' }}>USD</option>
                                <option value="SAR" {{ old('currency') == 'SAR' ? 'selected' : '' }}>SAR</option>
                                <option value="EUR" {{ old('currency') == 'EUR' ? 'selected' : '' }}>EUR</option>
                                <option value="GBP" {{ old('currency') == 'GBP' ? 'selected' : '' }}>GBP</option>
                                <option value="EGP" {{ old('currency') == 'EGP' ? 'selected' : '' }}>EGP</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Deadline</label>
                        <input type="date" name="deadline" class="form-control" value="{{ old('deadline') }}">
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control"
                                  placeholder="Describe the scope of this project...">{{ old('description') }}</textarea>
                    </div>
                </div>

                <div class="flex gap-3 mt-4">
                    <button type="submit" class="btn btn-primary">Create Project</button>
                    <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
