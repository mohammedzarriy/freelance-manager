<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class PaymentController extends Controller
{
    public function checkout(Invoice $invoice)
    {
        // For demonstration, we use the secret key from env
        // Stripe::setApiKey(config('services.stripe.secret'));

        // MOCK: Creating a Stripe Session (This is the logic for a Global product)
        /*
        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => ['name' => 'Invoice INV-' . $invoice->id],
                    'unit_amount' => $invoice->amount * 100,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('portal.payment.success', $invoice->project->client->portal_token),
            'cancel_url' => route('portal.show', $invoice->project->client->portal_token),
        ]);
        */

        // For this demo, let's just simulate the success redirect
        return redirect()->route('portal.payment.success', $invoice->project->client->portal_token)
            ->with('success', 'Payment successful (Demo Mode).');
    }

    public function success($token)
    {
        // In a real app, Stripe Webhook would update this
        // But for the demo/walkthrough, we can simulate it
        return view('portal.success', compact('token'));
    }
}
