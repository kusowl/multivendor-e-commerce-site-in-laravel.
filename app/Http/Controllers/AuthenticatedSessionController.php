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
        if (! Auth::attempt([$request->email, $request->password])) {
            return back()->withErrors([
                'email' => 'No matched account found',
            ]);
        }
    }
}
