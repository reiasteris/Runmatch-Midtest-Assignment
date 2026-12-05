@extends('layouts.app')
@section('title', 'Shoes')
@section('content')
<x-page-header title="Explore shoes" subtitle="Browse the catalog. Search by brand, model or category, then open a shoe for its full specs.">
    @auth
        @unless (auth()->user()->isAdmin())
            <a href="{{ route('preferences.create') }}" class="rm-btn rm-btn-primary"><x-icon name="zap" :size="16" /> Match me with shoes</a>
        @endunless
    @else
        <a href="{{ route('register') }}" class="rm-btn rm-btn-primary"><x-icon name="zap" :size="16" /> Match me with shoes</a>
    @endauth
</x-page-header>

<form method="GET" class="rm-card rm-filterbar" role="search" aria-label="Search and filter shoes">
    <div class="search">
        <label class="rm-sr" for="q">Search by brand, model or category</label>
        <input type="search" id="q" name="q" value="{{ $filters['q'] }}" class="form-control" placeholder="Search brand, model or category">
    </div>
    <div>
        <label class="rm-sr" for="brand">Brand</label>
        <select name="brand" id="brand" class="form-select">
            <option value="">All brands</option>
            @foreach ($brands as $b)<option value="{{ $b->id }}" @selected($filters['brand'] === (string) $b->id)>{{ $b->name }}</option>@endforeach
        </select>
    </div>
    <div>
        <label class="rm-sr" for="category">Category</label>
        <select name="category" id="category" class="form-select">
            <option value="">All categories</option>
            @foreach (\App\Models\Shoe::CATEGORIES as $c)<option value="{{ $c }}" @selected($filters['category'] === $c)>{{ $c }}</option>@endforeach
        </select>
    </div>
    <div>
        <label class="rm-sr" for="sort">Sort by</label>
        <select name="sort" id="sort" class="form-select">
            @foreach ($sorts as $value => $label)<option value="{{ $value }}" @selected($filters['sort'] === $value)>{{ $label }}</option>@endforeach
        </select>
    </div>
    <button class="rm-btn rm-btn-dark"><x-icon name="search" :size="16" /> Search</button>
    @if ($filters['q'] || $filters['brand'] || $filters['category'] || $filters['sort'] !== 'name')
        <a href="{{ route('shoes.index') }}" class="rm-btn rm-btn-ghost">Reset</a>
    @endif
</form>

@if ($shoes->isEmpty())
    <x-empty-state icon="search" title="No shoes found" text="Nothing matches that search. Try fewer filters or a different spelling.">
        <a href="{{ route('shoes.index') }}" class="rm-btn rm-btn-primary">See all shoes</a>
    </x-empty-state>
@else
    <p class="rm-resultcount" role="status">{{ $shoes->total() }} {{ $shoes->total() === 1 ? 'shoe' : 'shoes' }}</p>
    <div class="row g-3">
        @foreach ($shoes as $shoe)
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3"><x-shoe-card :shoe="$shoe" /></div>
        @endforeach
    </div>
    <div class="mt-4">{{ $shoes->links() }}</div>
@endif
@endsection
