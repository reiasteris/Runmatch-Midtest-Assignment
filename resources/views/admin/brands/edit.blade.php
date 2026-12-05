@extends('layouts.app')
@section('title', 'Edit brand')
@section('content')
<x-page-header :title="'Edit ' . $brand->name" />
<form method="POST" action="{{ route('admin.brands.update', $brand) }}" data-loading>
    @method('PUT')
    @include('admin.brands._form')
</form>
@endsection
