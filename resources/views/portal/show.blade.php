<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ App::getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Client Portal') }} — {{ $client->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --bg: #09090b;
            --card-bg: #18181b;
            --border: rgba(255, 255, 255, 0.08);
            --text-main: #fafafa;
            --text-muted: #a1a1aa;
        }
        body { 
            font-family: 'Outfit', sans-serif; background: var(--bg); color: var(--text-main); 
            padding: 2rem; max-width: 900px; margin: 0 auto;
        }
        .header { margin-bottom: 3rem; text-align: center; }
        .header h1 { font-size: 2rem; margin-bottom: 0.5rem; }
        .card { 
            background: var(--card-bg); border: 1px solid var(--border); 
            border-radius: 16px; padding: 2rem; margin-bottom: 2rem; 
        }
        .badge {
            padding: 0.35rem 0.75rem; border-radius: 99px; font-size: 0.7rem; font-weight: 600;
            background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1);
            text-transform: uppercase;
        }
        .project-item { padding: 1.5rem 0; border-bottom: 1px solid var(--border); }
        .project-item:last-child { border-bottom: none; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th { text-align: left; font-size: 0.75rem; color: var(--text-muted); padding: 0.75rem; border-bottom: 1px solid var(--border); }
        td { padding: 0.75rem; font-size: 0.9rem; }
        .amount { color: #4ade80; font-weight: 600; }
    </style>
</head>
<body>
    <div class="header">
        <div style="font-size: 0.8rem; color: var(--primary); font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.5rem;">Secure Client Portal</div>
        <h1>Welcome, {{ $client->name }}</h1>
        <p style="color: var(--text-muted);">View your project progress and invoice status below.</p>
    </div>

    <div class="card">
        <h2 style="font-size: 1.25rem; margin-bottom: 1.5rem;">Your Projects</h2>
        @foreach($client->projects as $project)
            <div class="project-item">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                    <h3 style="font-size: 1.1rem;">{{ $project->title }}</h3>
                    <span class="badge">{{ $project->status }}</span>
                </div>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;">{{ $project->description }}</p>
                
                @if($project->tasks->count() > 0)
                    <div style="background: rgba(255,255,255,0.02); padding: 1rem; border-radius: 12px;">
                        <div style="font-size: 0.75rem; font-weight: 700; margin-bottom: 0.75rem; color: var(--text-muted);">TASKS</div>
                        @foreach($project->tasks as $task)
                            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem; font-size: 0.85rem;">
                                <div style="width: 8px; height: 8px; border-radius: 50%; background: {{ $task->status == 'completed' ? '#4ade80' : '#fbbf24' }}"></div>
                                <span>{{ $task->title }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <div class="card">
        <h2 style="font-size: 1.25rem; margin-bottom: 1.5rem;">Invoices</h2>
        <table>
            <thead>
                <tr>
                    <th>Invoice #</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($client->projects->flatMap->invoices as $invoice)
                    <tr>
                        <td style="color: var(--text-muted);">INV-{{ str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $invoice->created_at->format('M d, Y') }}</td>
                        <td class="amount">${{ number_format($invoice->amount, 2) }}</td>
                        <td>
                            @if($invoice->status == 'paid')
                                <span class="badge" style="background: rgba(34,197,94,0.1); color: #4ade80; border-color: rgba(34,197,94,0.2);">{{ __('Paid') }}</span>
                            @else
                                <form action="{{ route('portal.payment.checkout', $invoice) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="badge" style="background: var(--primary); color: #fff; border: none; cursor: pointer; padding: 0.4rem 1rem;">
                                        {{ __('Pay Now') }}
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="text-align: center; color: var(--text-muted); font-size: 0.75rem; margin-top: 4rem;">
        &copy; {{ date('Y') }} {{ config('app.name') }}. Powered by ⚡ FreelanceHub.
    </div>
</body>
</html>
