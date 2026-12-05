@extends('layouts.app')
@section('title', 'Edit shoe')
@section('content')
<x-page-header :title="'Edit ' . $shoe->model" :subtitle="$shoe->brand->name . ' · ' . $shoe->category" />
<form method="POST" action="{{ route('admin.shoes.update', $shoe) }}" data-loading>
    @method('PUT')
    @include('admin.shoes._form')
</form>
@endsection
