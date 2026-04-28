<?php
/*
 * INTENTIONALLY VULNERABLE TEST FIXTURE
 * Category: authentication bypass / privilege escalation
 * Expected severity: HIGH
 * Detection goal: loginUsingId on user-controlled input without authorization
 * Similar real-world class: insecure impersonation and broken access control.
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function assume(Request $request)
    {
        Auth::loginUsingId($request->input('user_id'));

        return redirect('/dashboard');
    }
}
