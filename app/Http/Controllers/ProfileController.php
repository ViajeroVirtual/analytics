<?php

namespace App\Http\Controllers;

use App\Enums\AnalyticEvent;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Analytic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('pages.account.profile', [
            'user' => $request->user(),
            'ordersCount' => $request->user()->orders()->count(),
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $changedFields = array_keys($user->getDirty());
        $user->save();

        Analytic::record(AnalyticEvent::UserUpdate, meta: ['fields' => $changedFields]);

        return back()->with('success', 'Datos actualizados correctamente.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update(['password' => $validated['password']]);

        Analytic::record(AnalyticEvent::UserUpdate, meta: ['fields' => ['password']]);

        return back()->with('success', 'Contraseña actualizada.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('deletion', [
            'delete_password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Analytic::record(AnalyticEvent::UserDelete, meta: ['deleted_user_id' => $user->id]);

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Tu cuenta ha sido eliminada.');
    }
}
