<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientPortalController extends Controller
{
    public function show($token)
    {
        $client = Client::where('portal_token', $token)
            ->with(['projects.tasks', 'projects.invoices'])
            ->firstOrFail();

        return view('portal.show', compact('client'));
    }
}
