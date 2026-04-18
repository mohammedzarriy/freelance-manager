<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\TimeEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Projects
        $projectsQuery = $user->hasRole('Admin')
            ? Project::query()
            : Project::where('freelancer_id', $user->id);

        $totalProjects    = (clone $projectsQuery)->count();
        $activeProjects   = (clone $projectsQuery)->where('status', 'in_progress')->count();
        $completedProjects = (clone $projectsQuery)->where('status', 'completed')->count();

        // Earnings from paid invoices
        $totalEarnings = Invoice::whereIn('project_id', (clone $projectsQuery)->pluck('id'))
            ->where('status', 'paid')
            ->sum('amount');

        // Invoices overview
        $pendingInvoices = Invoice::whereIn('project_id', (clone $projectsQuery)->pluck('id'))
            ->whereIn('status', ['draft', 'sent'])
            ->count();

        // Expenses
        $totalExpenses = $user->hasRole('Admin')
            ? Expense::sum('amount')
            : Expense::where('user_id', $user->id)->sum('amount');

        // Recent projects
        $recentProjects = (clone $projectsQuery)
            ->with('client')
            ->latest()
            ->limit(5)
            ->get();

        // Recent expenses
        $recentExpenses = $user->hasRole('Admin')
            ? Expense::with('user')->latest()->limit(5)->get()
            : Expense::where('user_id', $user->id)->latest()->limit(5)->get();

        // Monthly Revenue data for chart
        $monthlyRevenue = [];
        for ($i = 0; $i < 6; $i++) {
            $month = now()->subMonths($i);
            $revenue = Invoice::whereIn('project_id', (clone $projectsQuery)->pluck('id'))
                ->where('status', 'paid')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('amount');
            
            $monthlyRevenue[] = [
                'month' => $month->format('M'),
                'amount' => (float)$revenue
            ];
        }
        $monthlyRevenue = array_reverse($monthlyRevenue);

        return view('dashboard', compact(
            'totalProjects',
            'activeProjects',
            'completedProjects',
            'totalEarnings',
            'pendingInvoices',
            'totalExpenses',
            'recentProjects',
            'recentExpenses',
            'monthlyRevenue'
        ));
    }
}
