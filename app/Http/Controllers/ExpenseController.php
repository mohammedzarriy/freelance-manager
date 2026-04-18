<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $expenses = $user->hasRole('Admin')
            ? Expense::with('user')->latest()->paginate(15)
            : Expense::where('user_id', $user->id)->latest()->paginate(15);

        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        return view('expenses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount'      => 'required|numeric|min:0',
            'category'    => 'required|string|max:100',
            'date'        => 'required|date',
            'description' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();
        Expense::create($validated);

        return redirect()->route('expenses.index')->with('success', 'Expense logged successfully.');
    }

    public function edit(Expense $expense)
    {
        $this->authorizeExpenseAccess($expense);
        return view('expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense)
    {
        $this->authorizeExpenseAccess($expense);

        $validated = $request->validate([
            'amount'      => 'required|numeric|min:0',
            'category'    => 'required|string|max:100',
            'date'        => 'required|date',
            'description' => 'nullable|string',
        ]);

        $expense->update($validated);

        return redirect()->route('expenses.index')->with('success', 'Expense updated successfully.');
    }

    public function destroy(Expense $expense)
    {
        $this->authorizeExpenseAccess($expense);
        $expense->delete();

        return redirect()->route('expenses.index')->with('success', 'Expense deleted successfully.');
    }

    private function authorizeExpenseAccess(Expense $expense): void
    {
        $user = Auth::user();
        if (!$user->hasRole('Admin') && $expense->user_id !== $user->id) {
            abort(403);
        }
    }
}
