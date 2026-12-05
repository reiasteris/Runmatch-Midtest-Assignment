@extends('layouts.app')
@section('title', $shoe->brand->name . ' ' . $shoe->model)
@section('content')
@php
    $tone = \App\Models\Shoe::categoryTone($shoe->category);
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
    $official = $shoe->officialLink();
    $store = $shoe->productLink();
@endphp

<nav class="rm-crumbs" aria-label="Breadcrumb">
    <a href="{{ route('shoes.index') }}">Shoes</a> / <a href="{{ route('shoes.index', ['brand' => $shoe->brand_id]) }}">{{ $shoe->brand->name }}</a>
</nav>

<div class="row g-4 g-lg-5">
    <div class="col-lg-6">
        <div class="rm-card p-2">
            <x-shoe-image class="rm-shoe-img--tall" :src="$shoe->imageSrc()" :alt="$shoe->brand->name . ' ' . $shoe->model" />
        </div>
    </div>
    <div class="col-lg-6">
        <span class="rm-brandname">{{ $shoe->brand->name }}</span>
        <h1 class="rm-detail-title">{{ $shoe->model }}</h1>
        <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="rm-pill {{ $tone === 'orange' ? 'rm-pill--orange' : ($tone === 'blue' ? 'rm-pill--blue' : '') }}">{{ $shoe->category }}</span>
            @if ($shoe->has_carbon_plate)<span class="rm-pill rm-pill--outline">Carbon plate</span>@endif
            @if ($shoe->release_date)<span class="rm-pill rm-pill--outline">Released {{ $shoe->release_date->format('M Y') }}</span>@endif
        </div>

        <div class="rm-price" style="font-size: 1.6rem">
            {{ $shoe->priceLabel() }}
            <small>MSRP, approximate. A converted USD price, not a guaranteed store price in Indonesia.</small>
        </div>

        @if ($shoe->description)
            <p class="mt-3">{{ $shoe->description }}</p>
        @endif

        <div class="rm-buy">
            @if ($official)
                <a href="{{ $official }}" class="rm-btn rm-btn-dark" target="_blank" rel="noopener noreferrer nofollow">View official product page <x-icon name="external" :size="16" /></a>
            @endif
            @if ($store)
                <a href="{{ $store }}" class="rm-btn rm-btn-outline" target="_blank" rel="noopener noreferrer nofollow"><x-icon name="store" :size="16" /> Find this shoe in a store</a>
            @endif
            @if ($isAdmin)
                <a href="{{ route('admin.shoes.edit', $shoe) }}" class="rm-btn rm-btn-ghost"><x-icon name="pencil" :size="16" /> Edit shoe</a>
            @endif
        </div>
        @unless ($official || $store)
            <p class="rm-small rm-muted">No store or official links have been added for this shoe yet.</p>
        @endunless

        @unless ($isAdmin)
            <div class="rm-card rm-card-body mt-3">
                <strong>Not sure it's the right one for you?</strong>
                <p class="rm-muted rm-small mb-3">Tell RunMatch how you run and it will show how this shoe stacks up against the rest.</p>
                <a href="{{ auth()->check() ? route('preferences.create') : route('register') }}" class="rm-btn rm-btn-primary rm-btn-sm"><x-icon name="zap" :size="15" /> Get my recommendations</a>
            </div>
        @endunless
    </div>
</div>

<div class="rm-section-title"><h2>Specs, in plain language</h2></div>
<div class="rm-card rm-card-body py-2">
    <dl class="mb-0">
        @foreach ($specs as $spec)
            <div class="rm-specrow">
                <dt>{{ $spec['label'] }}</dt>
                <dd>
                    <span class="val {{ $spec['value'] === null ? 'na' : '' }}">{{ $spec['value'] ?? 'Not listed' }}</span>
                    <span class="hint">{{ $spec['hint'] }}</span>
                </dd>
            </div>
        @endforeach
        <div class="rm-specrow">
            <dt>Release</dt>
            <dd>
                <span class="val {{ $shoe->release_date ? '' : 'na' }}">{{ $shoe->release_date ? $shoe->release_date->format('d M Y') . ($shoe->release_region ? ' · ' . $shoe->release_region : '') : 'Not listed' }}</span>
            </dd>
        </div>
    </dl>
</div>
@endsection
