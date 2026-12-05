@extends('layouts.app')
@section('title', 'Create account')
@section('content')
<div class="rm-auth">
    <div class="rm-card rm-card-body p-4">
        <h1>Create your account</h1>
        <p class="rm-muted">It takes a minute, and your profiles and results stay saved.</p>
        <form method="POST" action="{{ route('register') }}" data-loading>
            @csrf
            <x-field name="name" label="Your name" required autocomplete="name" />
            <x-field name="email" type="email" label="Email" required autocomplete="email" />
            <x-field name="password" type="password" label="Password" required autocomplete="new-password" hint="At least 8 characters." />
            <x-field name="password_confirmation" type="password" label="Confirm password" required autocomplete="new-password" />
            <button class="rm-btn rm-btn-primary w-100 rm-btn-lg">Create account</button>
        </form>
        <p class="text-center mt-3 mb-0 rm-small">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
    </div>
</div>
@endsection
