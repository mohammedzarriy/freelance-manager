<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $projectIds = $user->hasRole('Admin')
            ? Project::pluck('id')
            : Project::where('freelancer_id', $user->id)->pluck('id');

        $invoices = Invoice::whereIn('project_id', $projectIds)
            ->with('project.client')
            ->latest()
            ->paginate(15);

        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $user = Auth::user();
        $projects = $user->hasRole('Admin')
            ? Project::with('client')->get()
            : Project::where('freelancer_id', $user->id)->with('client')->get();

        return view('invoices.create', compact('projects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'amount'     => 'required|numeric|min:0',
            'status'     => 'required|in:draft,sent,paid',
            'due_date'   => 'nullable|date',
        ]);

        Invoice::create($validated);

        return redirect()->route('invoices.index')->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('project.client');
        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $user = Auth::user();
        $projects = $user->hasRole('Admin')
            ? Project::with('client')->get()
            : Project::where('freelancer_id', $user->id)->with('client')->get();

        return view('invoices.edit', compact('invoice', 'projects'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'amount'     => 'required|numeric|min:0',
            'status'     => 'required|in:draft,sent,paid',
            'due_date'   => 'nullable|date',
        ]);

        $invoice->update($validated);

        return redirect()->route('invoices.index')->with('success', 'Invoice updated successfully.');
    }

    public function send(Invoice $invoice)
    {
        // MOCK: Sending Email to client.email
        // Mail::to($invoice->project->client->email)->send(new InvoiceMail($invoice));
        
        $invoice->update(['status' => 'sent']);
        
        return back()->with('success', 'Invoice sent to ' . $invoice->project->client->email . ' (Mocked delivery).');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('invoices.index')->with('success', 'Invoice deleted successfully.');
    }

    public function downloadPDF(Invoice $invoice)
    {
        $invoice->load('project.client');
        
        $pdf = Pdf::loadView('invoices.pdf', compact('invoice'));
        
        return $pdf->download('invoice-' . str_pad($invoice->id, 4, '0', STR_PAD_LEFT) . '.pdf');
    }
}
