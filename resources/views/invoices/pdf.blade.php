<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; line-height: 1.6; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; }
        .header { display: flex; justify-content: space-between; margin-bottom: 40px; }
        .title { font-size: 28px; font-weight: bold; color: #4F46E5; }
        .info { margin-bottom: 20px; }
        .info table { width: 100%; }
        .info td { vertical-align: top; }
        .details { width: 100%; border-collapse: collapse; margin-top: 30px; }
        .details th { background: #f8f9fa; padding: 12px; text-align: left; border-bottom: 2px solid #eee; }
        .details td { padding: 12px; border-bottom: 1px solid #eee; }
        .total { margin-top: 30px; text-align: right; font-size: 20px; font-weight: bold; }
        .footer { margin-top: 50px; font-size: 12px; color: #777; text-align: center; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table style="width: 100%;">
            <tr>
                <td class="title">FreelanceHub</td>
                <td style="text-align: right;">
                    Invoice #: {{ str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}<br>
                    Created: {{ $invoice->created_at->format('M d, Y') }}<br>
                    Due: {{ $invoice->due_date ? $invoice->due_date->format('M d, Y') : 'N/A' }}
                </td>
            </tr>
        </table>

        <div class="info" style="margin-top: 40px;">
            <table style="width: 100%;">
                <tr>
                    <td>
                        <strong>From:</strong><br>
                        {{ Auth::user()->name }}<br>
                        {{ Auth::user()->email }}
                    </td>
                    <td style="text-align: right;">
                        <strong>To:</strong><br>
                        {{ $invoice->project->client->name }}<br>
                        {{ $invoice->project->client->email }}
                    </td>
                </tr>
            </table>
        </div>

        <table class="details">
            <thead>
                <tr>
                    <th>Description</th>
                    <th style="text-align: right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Project: {{ $invoice->project->title }}</td>
                    <td style="text-align: right;">${{ number_format($invoice->amount, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="total">
            Total: ${{ number_format($invoice->amount, 2) }}
        </div>

        <div class="footer">
            Thank you for your business!
        </div>
    </div>
</body>
</html>
