@extends('layouts.app')
@section('title', 'Admin overview')
@section('content')
<x-page-header title="Admin overview" subtitle="A quick look at the catalog and how RunMatch is being used.">
    <a href="{{ route('admin.shoes.create') }}" class="rm-btn rm-btn-primary"><x-icon name="plus" :size="16" /> Add shoe</a>
    <a href="{{ route('admin.shoes.index') }}" class="rm-btn rm-btn-outline">Manage shoes</a>
</x-page-header>

<div class="row g-3 mb-4">
    @foreach ([['Shoes in catalog', $shoeCount], ['Brands', $brandCount], ['Runners', $userCount], ['Recommendations run', $recommendationCount]] as [$label, $value])
        <div class="col-6 col-lg-3"><div class="rm-stat"><b>{{ $value }}</b><span>{{ $label }}</span></div></div>
    @endforeach
</div>

@if ($missingImageCount > 0)
    <div class="rm-alert rm-alert--warn">
        <x-icon name="info" />
        <div>
            <strong>{{ $missingImageCount }} {{ $missingImageCount === 1 ? 'shoe has' : 'shoes have' }} no product image yet.</strong>
            They show a placeholder until you add a real image link.
            <a href="{{ route('admin.shoes.index', ['image' => 'missing']) }}">See which ones</a>
        </div>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-5">
        <div class="rm-card">
            <div class="rm-card-body pb-2"><h2 class="h5 mb-0">Shoes per category</h2></div>
            @foreach ($byCategory as $cat => $total)
                <div class="rm-list-row"><span>{{ $cat }}</span><span class="rm-pill">{{ $total }}</span></div>
            @endforeach
        </div>
    </div>
    <div class="col-lg-7">
        <div class="rm-card">
            <div class="rm-card-body pb-2"><h2 class="h5 mb-0">Recently added</h2></div>
            @forelse ($latestShoes as $s)
                <div class="rm-list-row">
                    <div class="rm-shoecell">
                        <x-shoe-image class="rm-shoe-img--thumb" :src="$s->imageSrc()" :alt="''" />
                        <div><a href="{{ route('shoes.show', $s) }}">{{ $s->brand->name }} {{ $s->model }}</a><div class="rm-small rm-muted">{{ $s->category }}</div></div>
                    </div>
                    <a href="{{ route('admin.shoes.edit', $s) }}" class="rm-btn rm-btn-outline rm-btn-sm">Edit</a>
                </div>
            @empty
                <div class="rm-card-body rm-muted">No shoes yet. Add the first one.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
