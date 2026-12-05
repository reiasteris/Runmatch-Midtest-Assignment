@extends('layouts.app')
@section('title', 'Log in')
@section('content')
<div class="rm-auth">
    <div class="rm-card rm-card-body p-4">
        <h1>Welcome back</h1>
        <p class="rm-muted">Log in to pick up where you left off.</p>
        <form method="POST" action="{{ route('login') }}" data-loading>
            @csrf
            <x-field name="email" type="email" label="Email" required autocomplete="email" />
            <x-field name="password" type="password" label="Password" required autocomplete="current-password" />
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Keep me logged in</label>
            </div>
            <button class="rm-btn rm-btn-primary w-100 rm-btn-lg">Log in</button>
        </form>
        <p class="text-center mt-3 mb-0 rm-small">New here? <a href="{{ route('register') }}">Create an account</a></p>
    </div>
</div>
@endsection
