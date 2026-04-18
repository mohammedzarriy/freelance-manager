<x-app-layout>
    <x-slot name="title">Invoice INV-{{ str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('invoices.download', $invoice) }}" class="btn btn-primary">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Download PDF
        </a>
        <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-secondary">Edit</a>
        <form method="POST" action="{{ route('invoices.destroy', $invoice) }}"
              onsubmit="return confirm('Delete this invoice?')" style="display:inline;">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete</button>
        </form>
    </x-slot>

    <div style="max-width:680px;">
        <!-- Invoice Card (print-friendly) -->
        <div class="card" id="invoice-print">
            <!-- Header -->
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:2rem;
                        padding-bottom:1.5rem;border-bottom:1px solid rgba(99,102,241,.2);">
                <div>
                    <h2 style="font-size:1.5rem;font-weight:700;
                               background:linear-gradient(135deg,#818cf8,#a78bfa);
                               -webkit-background-clip:text;-webkit-text-fill-color:transparent;">
                        ⚡ FreelanceHub
                    </h2>
                    <p style="color:#64748b;font-size:.85rem;margin-top:.25rem;">Freelance Management Platform</p>
                </div>
                <div style="text-align:right;">
                    <p style="font-size:1.1rem;font-weight:700;color:#e2e8f0;">
                        INV-{{ str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}
                    </p>
                    <span class="badge badge-{{ $invoice->status }}" style="font-size:.8rem;">
                        {{ ucfirst($invoice->status) }}
                    </span>
                </div>
            </div>

            <!-- Billing Info -->
            <div class="grid grid-2" style="margin-bottom:2rem;">
                <div>
                    <p style="font-size:.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.4rem;">Billed To</p>
                    <p style="color:#e2e8f0;font-weight:600;">{{ $invoice->project->client->name }}</p>
                    @if($invoice->project->client->company)
                        <p style="color:#94a3b8;font-size:.875rem;">{{ $invoice->project->client->company }}</p>
                    @endif
                    @if($invoice->project->client->email)
                        <p style="color:#94a3b8;font-size:.875rem;">{{ $invoice->project->client->email }}</p>
                    @endif
                </div>
                <div>
                    <p style="font-size:.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.4rem;">Invoice Details</p>
                    <p style="color:#94a3b8;font-size:.875rem;">
                        <span style="color:#64748b;">Created:</span>
                        {{ $invoice->created_at->format('M d, Y') }}
                    </p>
                    @if($invoice->due_date)
                        <p style="color:#94a3b8;font-size:.875rem;">
                            <span style="color:#64748b;">Due:</span>
                            {{ $invoice->due_date->format('M d, Y') }}
                        </p>
                    @endif
                </div>
            </div>

            <!-- Line Item -->
            <div style="background:rgba(99,102,241,.07);border-radius:10px;overflow:hidden;margin-bottom:1.5rem;">
                <table style="width:100%;border-collapse:collapse;">
                    <thead>
                        <tr style="border-bottom:1px solid rgba(99,102,241,.15);">
                            <th style="padding:.75rem 1rem;text-align:left;font-size:.75rem;color:#64748b;text-transform:uppercase;">Description</th>
                            <th style="padding:.75rem 1rem;text-align:right;font-size:.75rem;color:#64748b;text-transform:uppercase;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="padding:.85rem 1rem;color:#e2e8f0;">{{ $invoice->project->title }}</td>
                            <td style="padding:.85rem 1rem;text-align:right;color:#4ade80;font-weight:600;font-size:1.05rem;">
                                ${{ number_format($invoice->amount, 2) }}
                            </td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr style="border-top:1px solid rgba(99,102,241,.15);">
                            <td style="padding:.85rem 1rem;font-weight:600;color:#e2e8f0;">Total</td>
                            <td style="padding:.85rem 1rem;text-align:right;font-weight:700;color:#4ade80;font-size:1.15rem;">
                                ${{ number_format($invoice->amount, 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Quick status update -->
            <div style="display:flex;gap:.75rem;align-items:center;">
                <form method="POST" action="{{ route('invoices.update', $invoice) }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="project_id" value="{{ $invoice->project_id }}">
                    <input type="hidden" name="amount" value="{{ $invoice->amount }}">
                    <input type="hidden" name="due_date" value="{{ $invoice->due_date?->format('Y-m-d') }}">
                    <select name="status" onchange="this.form.submit()" class="form-control"
                            style="width:auto;padding:.4rem .75rem;font-size:.85rem;cursor:pointer;">
                        <option value="draft" {{ $invoice->status=='draft' ? 'selected':'' }}>Draft</option>
                        <option value="sent"  {{ $invoice->status=='sent'  ? 'selected':'' }}>Sent</option>
                        <option value="paid"  {{ $invoice->status=='paid'  ? 'selected':'' }}>Paid</option>
                    </select>
                </form>
                <span style="color:#64748b;font-size:.8rem;">Update status</span>
            </div>
        </div>
    </div>
</x-app-layout>
