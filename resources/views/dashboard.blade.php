@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<section class="rm-welcome">
    <div>
        <h1>Hey {{ $firstName }}{{ $preferenceCount === 0 ? ", let's find your first pair." : ', ready for your next pair?' }}</h1>
        <p>
            @if ($preferenceCount === 0)
                Tell us how you like to run and we'll line up the shoes that fit.
            @else
                {{ $preferenceCount }} saved {{ $preferenceCount === 1 ? 'profile' : 'profiles' }} and {{ $recommendationCount }} past {{ $recommendationCount === 1 ? 'result' : 'results' }}. Start fresh or reuse a profile below.
            @endif
        </p>
    </div>
    <a href="{{ route('preferences.create') }}" class="rm-btn rm-btn-primary rm-btn-lg"><x-icon name="zap" /> Find my shoes</a>
</section>

<div class="row g-4 mt-1">
    <div class="col-lg-6">
        <div class="rm-section-title mt-3"><div><h2>Saved profiles</h2><div class="rm-small rm-muted">Reusable preferences. One click for fresh matches.</div></div><a href="{{ route('preferences.index') }}">All profiles</a></div>
        <div class="rm-card">
            @forelse ($preferences as $p)
                <div class="rm-list-row">
                    <div class="min-w-0">
                        <a class="title" href="{{ route('preferences.edit', $p) }}">{{ $p->name }}</a>
                        <div class="rm-small rm-muted">{{ $p->chips() ? implode(' · ', array_slice($p->chips(), 0, 3)) : 'Open to anything' }}</div>
                    </div>
                    <form method="POST" action="{{ route('recommendations.store', $p) }}" data-loading>@csrf
                        <button class="rm-btn rm-btn-dark rm-btn-sm">Get recommendations</button>
                    </form>
                </div>
            @empty
                <div class="rm-card-body rm-muted">No profiles yet. Create one and it will show up here.</div>
            @endforelse
        </div>
    </div>
    <div class="col-lg-6">
        <div class="rm-section-title mt-3"><div><h2>Recent results</h2><div class="rm-small rm-muted">What we found for you, saved as history.</div></div><a href="{{ route('recommendations.index') }}">All history</a></div>
        <div class="rm-card">
            @forelse ($recommendations as $r)
                @php $top = $r->items->first(); @endphp
                <div class="rm-list-row">
                    <div>
                        <a class="title" href="{{ route('recommendations.show', $r) }}">{{ $r->preference_snapshot['name'] ?? 'Recommendation' }}</a>
                        <div class="rm-small rm-muted">
                            {{ $r->generated_at->format('d M Y, H:i') }}
                            @if ($top) · Top pick: {{ $top->shoe_snapshot['brand'] }} {{ $top->shoe_snapshot['model'] }} @endif
                        </div>
                    </div>
                    @if ($top)<span class="rm-pill rm-pill--lime">{{ round($top->matching_score) }}%</span>@endif
                </div>
            @empty
                <div class="rm-card-body rm-muted">Nothing here yet. Your first recommendation will appear once you run a profile.</div>
            @endforelse
        </div>
    </div>
</div>

@if ($featuredShoes->isNotEmpty())
    <div class="rm-section-title"><div><h2>Worth a look</h2><div class="rm-small rm-muted">The shoes with the highest overall score in the catalog.</div></div><a href="{{ route('shoes.index') }}">Explore all shoes</a></div>
    <div class="row g-3">
        @foreach ($featuredShoes as $shoe)
            <div class="col-12 col-sm-6 col-lg-3"><x-shoe-card :shoe="$shoe" /></div>
        @endforeach
    </div>
@endif
@endsection
