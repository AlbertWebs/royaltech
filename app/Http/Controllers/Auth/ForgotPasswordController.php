<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    public function sendResetLinkEmail(Request $request)
    {
        Password::sendResetLink($request->validate(['email' => 'required|email']));

        return back()->with('status', 'If an account matches that email, you’ll receive a password reset link.');
    }
}
