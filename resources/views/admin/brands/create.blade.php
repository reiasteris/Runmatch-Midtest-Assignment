@extends('layouts.app')
@section('title', 'Add brand')
@section('content')
<x-page-header title="Add a brand" />
<form method="POST" action="{{ route('admin.brands.store') }}" data-loading>
    @include('admin.brands._form')
</form>
@endsection
