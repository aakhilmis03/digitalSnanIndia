<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    private const ADMIN_LOGIN_ID = 'Digitalgoel9743';
    private const ADMIN_PASSWORD = 'digital@!!SS123';

    public function showLoginForm(Request $request): RedirectResponse|View
    {
        if ($request->session()->get('admin_authenticated')) {
            return redirect()->route('admin.bookings.index');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'login_id' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (
            $validated['login_id'] === self::ADMIN_LOGIN_ID &&
            $validated['password'] === self::ADMIN_PASSWORD
        ) {
            $request->session()->put('admin_authenticated', true);
            $request->session()->regenerate();

            return redirect()->route('admin.bookings.index');
        }

        return back()
            ->withErrors([
                'login_id' => 'The provided login ID or password is incorrect.',
            ])
            ->withInput($request->only('login_id'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('status', 'You have been signed out.');
    }
}

