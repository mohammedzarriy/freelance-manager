<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Client Portal (Public)
Route::get('/portal/{token}', [\App\Http\Controllers\ClientPortalController::class, 'show'])->name('portal.show');
Route::post('/portal/invoice/{invoice}/pay', [\App\Http\Controllers\PaymentController::class, 'checkout'])->name('portal.payment.checkout');
Route::get('/portal/{token}/success', [\App\Http\Controllers\PaymentController::class, 'success'])->name('portal.payment.success');

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Clients
    Route::resource('clients', ClientController::class);

    // Projects
    Route::resource('projects', ProjectController::class);

    // Tasks (nested under projects)
    Route::post('/projects/{project}/tasks', [TaskController::class, 'store'])->name('projects.tasks.store');
    Route::patch('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    // Invoices
    Route::resource('invoices', InvoiceController::class);
    Route::get('/invoices/{invoice}/download', [InvoiceController::class, 'downloadPDF'])->name('invoices.download');
    Route::post('/invoices/{invoice}/send', [InvoiceController::class, 'send'])->name('invoices.send');

    // Expenses
    Route::resource('expenses', ExpenseController::class)->except(['show']);

    // Time Entries
    Route::get('/time-entries', [\App\Http\Controllers\TimeEntryController::class, 'index'])->name('time-entries.index');
    Route::post('/time-entries', [\App\Http\Controllers\TimeEntryController::class, 'store'])->name('time-entries.store');
    Route::delete('/time-entries/{timeEntry}', [\App\Http\Controllers\TimeEntryController::class, 'destroy'])->name('time-entries.destroy');

    // Language switcher
    Route::get('/lang/{locale}', function ($locale) {
        if (in_array($locale, ['en', 'ar'])) {
            session(['locale' => $locale]);
        }
        return back();
    })->name('lang.switch');

    // Activity Logs (Admin only)
    Route::get('/activity-logs', function() {
        if (!auth()->user()->hasRole('Admin')) abort(403);
        $activities = \Spatie\Activitylog\Models\Activity::with('causer', 'subject')->latest()->paginate(50);
        return view('activity-logs.index', compact('activities'));
    })->name('activity-logs.index');
});

require __DIR__.'/auth.php';
