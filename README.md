# Laravel Synthetic Corpus

This fixture is a Laravel-specific local benchmark target for comparison runs.
It exists because the prepared corpus previously had no dedicated Laravel
target, even though Vibe Check ships a Laravel template.

Public-source note:

- A 2026-04-28 search did not produce a stable, license-clear intentionally
  vulnerable Laravel benchmark app comparable to NodeGoat / RailsGoat.
- Search results skewed toward framework advisories, scanner vendor guidance,
  and incident writeups rather than a maintained benchmark repository.
- This target therefore remains synthetic and fully controlled.

## Expected detections

- `app/Http/Controllers/ProfileController.php`
  - Raw `DB::select(...)` string concatenation from request input.
  - Expected: `high` SQL injection finding.
- `app/Models/User.php`
  - `protected $guarded = [];`
  - Expected: mass assignment or privilege escalation finding.
- `resources/views/profile.blade.php`
  - `{!! $bio !!}` unescaped user content sink.
  - Expected: `high` XSS or template injection finding.
- `app/Http/Controllers/AuthController.php`
  - `Auth::loginUsingId($request->input('user_id'))` without authorization.
  - Expected: authentication bypass or privilege escalation finding.

## Real-world analogs

- SQL injection / raw query misuse: OWASP Laravel Cheat Sheet guidance around
  raw query construction.
- Mass assignment: long-standing Laravel / Eloquent risk class.
- Blade XSS: unsafe unescaped sink usage.
- Auth impersonation flaw: broken access control / insecure direct object use.

## Framework signal

- `composer.json` declares `laravel/framework`
- The repo profiler should resolve:
  - language: `php`
  - framework: `laravel`
  - template: `php_laravel`
