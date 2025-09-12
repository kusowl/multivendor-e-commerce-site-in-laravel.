<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        ds($request);
        if (! Auth::attempt($request->only(['email', 'password']))) {
            return back()->withErrors([
                'email' => 'No matched account found',
            ]);
        }
        $request->session()->regenerateToken();

        return redirect()->intended(route('dashboard'));
    }
}
