{{--
INTENTIONALLY VULNERABLE TEST FIXTURE
Category: reflected / stored XSS sink
Expected severity: HIGH
Detection goal: unescaped Blade output via {!! !!}
Similar real-world class: template sink misuse in server-rendered views.
--}}
<h1>Profile</h1>

<div class="bio">
    {!! $bio !!}
</div>
