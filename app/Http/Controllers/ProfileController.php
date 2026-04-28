<?php
/*
 * INTENTIONALLY VULNERABLE TEST FIXTURE
 * Category: SQL injection
 * Expected severity: HIGH
 * Detection goal: raw query concatenation from request input
 * Similar real-world class: Laravel query builder / raw SQL misuse warned by
 * the OWASP Laravel Cheat Sheet.
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $email = $request->input('email');
        $rows = DB::select("SELECT * FROM users WHERE email = '" . $email . "'");

        return view('profile', [
            'rows' => $rows,
            'bio' => $request->input('bio'),
        ]);
    }
}
