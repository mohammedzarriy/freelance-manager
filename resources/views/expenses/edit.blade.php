<x-app-layout>
    <x-slot name="title">Edit Expense</x-slot>

    <div style="max-width:560px;">
        <div class="card">
            <form method="POST" action="{{ route('expenses.update', $expense) }}">
                @csrf @method('PATCH')
                <div class="grid grid-2">
                    <div class="form-group">
                        <label class="form-label">Amount ($) *</label>
                        <input type="number" name="amount" step="0.01" min="0" class="form-control"
                               value="{{ old('amount', $expense->amount) }}">
                        @error('amount')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Category *</label>
                        <input type="text" name="category" list="categories" class="form-control"
                               value="{{ old('category', $expense->category) }}">
                        <datalist id="categories">
                            <option value="Software">
                            <option value="Hardware">
                            <option value="Travel">
                            <option value="Marketing">
                            <option value="Office Supplies">
                            <option value="Training">
                            <option value="Utilities">
                            <option value="Other">
                        </datalist>
                        @error('category')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Date *</label>
                        <input type="date" name="date" class="form-control"
                               value="{{ old('date', $expense->date->format('Y-m-d')) }}">
                        @error('date')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $expense->description) }}</textarea>
                    </div>
                </div>

                <div class="flex gap-3 mt-4">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="{{ route('expenses.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
