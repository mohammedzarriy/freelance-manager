<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Success') }} — {{ __('Payment Received') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #22c55e;
            --bg: #09090b;
            --card-bg: #18181b;
            --text-main: #fafafa;
            --text-muted: #a1a1aa;
        }
        body { 
            font-family: 'Outfit', sans-serif; background: var(--bg); color: var(--text-main); 
            height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0;
        }
        .card { 
            background: var(--card-bg); border: 1px solid rgba(255, 255, 255, 0.08); 
            border-radius: 24px; padding: 3rem; text-align: center; max-width: 400px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .icon {
            width: 80px; height: 80px; background: rgba(34, 197, 94, 0.1); border-radius: 50%;
            display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem;
            color: var(--primary);
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">
            <svg width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h1 style="font-size: 1.5rem; margin-bottom: 1rem;">Payment Successful!</h1>
        <p style="color: var(--text-muted); line-height: 1.6; margin-bottom: 2rem;">Thank you for your business. Your payment has been processed and your invoice is now marked as paid.</p>
        <a href="{{ route('portal.show', $token) }}" style="display: block; background: var(--text-main); color: var(--bg); padding: 0.75rem; border-radius: 12px; font-weight: 600; text-decoration: none;">Return to Portal</a>
    </div>
</body>
</html>
