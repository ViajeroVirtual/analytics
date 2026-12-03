<?php

namespace App\Http\Controllers;

use App\Enums\AnalyticEvent;
use App\Http\Requests\ContactRequest;
use App\Models\Analytic;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('pages.contact');
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        Analytic::record(AnalyticEvent::ContactSubmit, meta: ['subject' => $request->validated('subject')]);

        return back()->with('success', 'Mensaje recibido. Nuestro equipo te responderá en menos de 24 horas.');
    }
}
