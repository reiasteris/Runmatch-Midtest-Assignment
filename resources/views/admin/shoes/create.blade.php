@extends('layouts.app')
@section('title', 'Add shoe')
@section('content')
<x-page-header title="Add a shoe" subtitle="Fill in what you know. Only the brand, model and category are required." />
<form method="POST" action="{{ route('admin.shoes.store') }}" data-loading>
    @include('admin.shoes._form')
</form>
@endsection
