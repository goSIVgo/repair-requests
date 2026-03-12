<?php

namespace App\Http\Controllers;

use App\Models\Request;
use Illuminate\Http\Request as HttpRequest;

class RequestController extends Controller
{
    public function create()
    {
        return view('create-request');
    }

    public function store(HttpRequest $request)
    {
        $validated = $request->validate([
            'clientName' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'problemText' => 'required|string',
        ]);

        $validated['status'] = 'new';
        $validated['assigned_to'] = null;

        Request::create($validated);

        return redirect('/dashboard')->with('success', 'Заявка создана!');
    }
}