@extends('layouts.app')
@section('title', 'Find your next running shoe')
@section('content')
@php $maxWeight = $weights->max('weight'); @endphp

<section class="rm-hero">
    <div class="row align-items-center g-4 g-lg-5">
        <div class="col-lg-7">
            <h1>Find Your Next <em>Running Companion.</em></h1>
            <p class="lead">Discover running shoes that match your running style, preferences, and budget. Less guessing, better choices.</p>
            <div class="rm-actions">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="rm-btn rm-btn-primary rm-btn-lg">Go to admin overview <x-icon name="arrow-right" /></a>
                    @else
                        <a href="{{ route('preferences.create') }}" class="rm-btn rm-btn-primary rm-btn-lg">Find My Running Shoes <x-icon name="arrow-right" /></a>
                    @endif
                @else
                    <a href="{{ route('register') }}" class="rm-btn rm-btn-primary rm-btn-lg">Find My Running Shoes <x-icon name="arrow-right" /></a>
                @endauth
                <a href="{{ route('shoes.index') }}" class="rm-btn rm-btn-light rm-btn-lg">Explore Shoes</a>
            </div>
            <p class="rm-hero-meta mb-0">{{ $shoeCount }} shoes from {{ $brandCount }} brands, ready to explore.</p>
        </div>
        <div class="col-lg-5">
            <div class="rm-weights">
                <h2>What shapes your match</h2>
                <p>The shoe traits we compare, and how much each one counts. Anything you leave open is skipped and the rest are rebalanced.</p>
                @foreach ($weights as $w)
                    <div class="rm-weight-row">
                        <span>{{ $w['label'] }}</span>
                        <span class="track"><span class="fill" style="width: {{ round($w['weight'] / $maxWeight * 100) }}%"></span></span>
                        <b>{{ $w['weight'] }}</b>
                    </div>
                @endforeach
                <p class="mt-3 mb-0">Base weights out of 100. The shoe's overall score adds the last 5.</p>
            </div>
        </div>
    </div>
</section>

<div class="rm-section-title"><h2>How RunMatch works</h2></div>
<div class="rm-steps">
    <div class="rm-step">
        <h3>Tell us how you run</h3>
        <p>Pick your running purpose, budget and the feel you like. Skip anything you don't care about.</p>
    </div>
    <div class="rm-step">
        <h3>See your best matches</h3>
        <p>We filter by budget and brand, then score every shoe from 0 to 100 against what you picked.</p>
    </div>
    <div class="rm-step">
        <h3>Know why, then decide</h3>
        <p>Each result explains itself in plain language, and the full specs are one click away.</p>
    </div>
</div>

<div class="rm-section-title"><h2>Shoes for every kind of run</h2><a href="{{ route('shoes.index') }}">Browse all shoes</a></div>
<div class="rm-cats">
    @foreach ($categories as $category => $info)
        @php $n = $byCategory[$category] ?? 0; @endphp
        <a href="{{ route('shoes.index', ['category' => $category]) }}" class="rm-cat-card" data-tone="{{ $info['tone'] }}">
            <h3>{{ $info['label'] }}</h3>
            <p>{{ $info['blurb'] }}</p>
            <span class="count">{{ $n }} {{ $n === 1 ? 'shoe' : 'shoes' }}</span>
        </a>
    @endforeach
</div>
@endsection
