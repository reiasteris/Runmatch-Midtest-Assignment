@extends('layouts.app')
@section('title', 'New profile')
@section('content')
<x-page-header title="Tell us how you run" subtitle="Answer what you can and skip the rest. You only need to name the profile, and you can edit it any time." />
<form method="POST" action="{{ route('preferences.store') }}" data-loading>
    @include('preferences._form')
</form>
@endsection
