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
        $messages = [
            'clientName.required' => 'Поле "Имя клиента" обязательно для заполнения',
            'phone.required' => 'Поле "Телефон" обязательно для заполнения',
            'phone.regex' => 'Телефон может содержать только цифры, пробелы, скобки и знаки + и -',
            'address.required' => 'Поле "Адрес" обязательно для заполнения',
            'problemText.required' => 'Поле "Описание проблемы" обязательно для заполнения',
        ];

        $validated = $request->validate([
            'clientName' => 'required|string|max:255',
            'phone' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9\s\+\-\(\)]+$/'
            ],
            'address' => 'required|string',
            'problemText' => 'required|string',
        ], $messages);

        $validated['status'] = 'new';
        $validated['assigned_to'] = null;

        Request::create($validated);

        return redirect('/dashboard')->with('success', 'Заявка успешно создана!');
    }
}