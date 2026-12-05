@extends('layouts.app')
@section('title', 'Your matches')
@section('content')
@php $hasFilters = $filters['brand'] || $filters['category'] || $filters['sort'] !== 'match'; @endphp

<nav class="rm-crumbs" aria-label="Breadcrumb">
    <a href="{{ route('recommendations.index') }}">History</a> / <span>Results</span>
</nav>

<x-page-header title="Your matches" :subtitle="'From the profile “' . ($pref['name'] ?? 'saved profile') . '”, generated ' . $recommendation->generated_at->format('d M Y, H:i') . '.'">
    @if ($canEdit)
        <a href="{{ route('preferences.edit', $recommendation->preference_id) }}" class="rm-btn rm-btn-outline"><x-icon name="pencil" :size="16" /> Edit profile</a>
        <form method="POST" action="{{ route('recommendations.store', $recommendation->preference_id) }}" data-loading class="m-0">@csrf
            <button class="rm-btn rm-btn-dark"><x-icon name="zap" :size="16" /> Run again</button>
        </form>
    @endif
</x-page-header>

<div class="rm-card rm-summarybar">
    <div>
        <div class="rm-eyebrow mb-1">Your picks</div>
        <div class="rm-chips">
            @forelse ($chips as $chip)<span class="rm-chip">{{ $chip }}</span>@empty<span class="rm-chip">Open to anything</span>@endforelse
        </div>
    </div>
    <div class="rm-small rm-muted">Ranked by match score. Prices are approximate MSRPs.</div>
</div>

@if ($totalCount === 0)
    <x-empty-state icon="search" title="No shoes matched this time" text="Nothing in the catalog fit your budget and brand limits. Try a higher budget or leave the brand open, then run it again.">
        @if ($canEdit)<a href="{{ route('preferences.edit', $recommendation->preference_id) }}" class="rm-btn rm-btn-primary"><x-icon name="pencil" :size="16" /> Adjust my profile</a>@endif
        <a href="{{ route('shoes.index') }}" class="rm-btn rm-btn-outline">Browse all shoes</a>
    </x-empty-state>
@else
    <form method="GET" class="rm-toolbar" aria-label="Sort and filter results">
        <div class="rm-field">
            <label class="rm-label" for="sort">Sort by</label>
            <select name="sort" id="sort" class="form-select" onchange="this.form.submit()">
                <option value="match" @selected($filters['sort'] === 'match')>Best match</option>
                <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Price: low to high</option>
                <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Price: high to low</option>
            </select>
        </div>
        <div class="rm-field">
            <label class="rm-label" for="brand">Brand</label>
            <select name="brand" id="brand" class="form-select" onchange="this.form.submit()">
                <option value="">All brands</option>
                @foreach ($brands as $b)<option value="{{ $b }}" @selected($filters['brand'] === $b)>{{ $b }}</option>@endforeach
            </select>
        </div>
        <div class="rm-field">
            <label class="rm-label" for="category">Category</label>
            <select name="category" id="category" class="form-select" onchange="this.form.submit()">
                <option value="">All categories</option>
                @foreach ($categories as $c)<option value="{{ $c }}" @selected($filters['category'] === $c)>{{ $c }}</option>@endforeach
            </select>
        </div>
        <noscript><button class="rm-btn rm-btn-dark">Apply</button></noscript>
        @if ($hasFilters)
            <a href="{{ route('recommendations.show', $recommendation) }}" class="rm-btn rm-btn-ghost">Reset</a>
        @endif
    </form>

    @if ($cards->isEmpty())
        <x-empty-state icon="sliders" title="No shoes match these filters" :text="'Try a different brand or category, or reset the filters to see all ' . $totalCount . ' matches.'">
            <a href="{{ route('recommendations.show', $recommendation) }}" class="rm-btn rm-btn-primary">Reset filters</a>
        </x-empty-state>
    @else
        <p class="rm-resultcount" role="status">Showing {{ $cards->count() }} of {{ $totalCount }} {{ $totalCount === 1 ? 'match' : 'matches' }}.</p>
        <div class="row g-4">
            @foreach ($cards as $card)
                <div class="col-12 col-md-6 col-xl-4"><x-result-card :card="$card" /></div>
            @endforeach
        </div>
    @endif

    <p class="rm-small rm-muted mt-4">Match scores and specs are saved as of {{ $recommendation->generated_at->format('d M Y') }}, so later catalog edits won't change these results. Images and store links come from the current catalog.</p>
@endif
@endsection
