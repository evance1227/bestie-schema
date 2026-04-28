<?php
/*
 * INTENTIONALLY VULNERABLE TEST FIXTURE
 * Category: mass assignment
 * Expected severity: HIGH
 * Detection goal: unrestricted guarded model allowing unsafe attribute writes
 * Similar real-world class: mass assignment flaws documented by OWASP and
 * Laravel security guidance.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $guarded = [];
}
