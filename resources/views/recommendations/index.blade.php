@extends('layouts.app')
@section('title', 'History')
@section('content')
<x-page-header title="History" subtitle="Every time you ask for recommendations, the results are saved here so you can revisit them.">
    <a href="{{ route('preferences.index') }}" class="rm-btn rm-btn-outline"><x-icon name="sliders" :size="16" /> Saved profiles</a>
    <a href="{{ route('preferences.create') }}" class="rm-btn rm-btn-primary"><x-icon name="plus" :size="16" /> New search</a>
</x-page-header>

@if ($recommendations->isEmpty())
    <x-empty-state icon="clock" title="No results yet" text="Once you get recommendations from a profile, they'll be saved here.">
        <a href="{{ route('preferences.create') }}" class="rm-btn rm-btn-primary">Find my shoes</a>
    </x-empty-state>
@else
    <div class="rm-card">
        @foreach ($recommendations as $r)
            @php $top = $r->items->first(); $chips = \App\Models\Preference::chipsFromArray($r->preference_snapshot ?? []); @endphp
            <div class="rm-list-row flex-wrap">
                <div style="min-width: 240px; flex: 1">
                    <a class="title" href="{{ route('recommendations.show', $r) }}">{{ $r->preference_snapshot['name'] ?? 'Recommendation' }}</a>
                    <div class="rm-small rm-muted">
                        {{ $r->generated_at->format('d M Y, H:i') }} · {{ $r->result_count }} {{ $r->result_count === 1 ? 'shoe' : 'shoes' }}
                        @if ($top) · Top pick: {{ $top->shoe_snapshot['brand'] }} {{ $top->shoe_snapshot['model'] }} ({{ round($top->matching_score) }}%) @endif
                    </div>
                    @if ($chips)
                        <div class="rm-chips mt-2">@foreach ($chips as $chip)<span class="rm-chip">{{ $chip }}</span>@endforeach</div>
                    @endif
                </div>
                <div class="rm-actions">
                    <a href="{{ route('recommendations.show', $r) }}" class="rm-btn rm-btn-dark rm-btn-sm">View results</a>
                    <form method="POST" action="{{ route('recommendations.destroy', $r) }}" class="m-0"
                          onsubmit="return confirm('Remove these results from your history? Your saved profile stays.')">@csrf @method('DELETE')
                        <button class="rm-btn rm-btn-danger rm-btn-sm" aria-label="Delete these results"><x-icon name="trash" :size="15" /></button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $recommendations->links() }}</div>
@endif
@endsection
