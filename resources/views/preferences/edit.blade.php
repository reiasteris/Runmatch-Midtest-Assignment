@extends('layouts.app')
@section('title', 'Edit profile')
@section('content')
<x-page-header title="Edit profile" subtitle="Changes only affect future recommendations. Your past results stay exactly as they were." />
<form method="POST" action="{{ route('preferences.update', $preference) }}" data-loading>
    @method('PUT')
    @include('preferences._form')
</form>
@endsection
