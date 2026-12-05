@extends('layouts.app')
@section('title', 'My profiles')
@section('content')
<x-page-header title="Your profiles" subtitle="Save the way you like to run, then reuse a profile any time to get fresh recommendations.">
    <a href="{{ route('recommendations.index') }}" class="rm-btn rm-btn-outline"><x-icon name="clock" /> Past results</a>
    <a href="{{ route('preferences.create') }}" class="rm-btn rm-btn-primary"><x-icon name="plus" /> New profile</a>
</x-page-header>

@if ($preferences->isEmpty())
    <x-empty-state icon="sliders" title="No profiles yet" text="A profile is a saved set of preferences, like your budget and the feel you like. Make one and RunMatch will do the shoe hunting.">
        <a href="{{ route('preferences.create') }}" class="rm-btn rm-btn-primary"><x-icon name="plus" /> Create your first profile</a>
    </x-empty-state>
@else
    <div class="row g-3">
        @foreach ($preferences as $p)
            <div class="col-md-6 col-xl-4">
                <div class="rm-card rm-profile">
                    <h3>{{ $p->name }}</h3>
                    <div class="rm-chips">
                        @forelse ($p->chips() as $chip)
                            <span class="rm-chip">{{ $chip }}</span>
                        @empty
                            <span class="rm-chip">Open to anything</span>
                        @endforelse
                    </div>
                    <div class="rm-profile-actions">
                        <form method="POST" action="{{ route('recommendations.store', $p) }}" data-loading>@csrf
                            <button class="rm-btn rm-btn-dark rm-btn-sm"><x-icon name="zap" :size="15" /> Get recommendations</button>
                        </form>
                        <a href="{{ route('preferences.edit', $p) }}" class="rm-btn rm-btn-outline rm-btn-sm"><x-icon name="pencil" :size="15" /> Edit</a>
                        <form method="POST" action="{{ route('preferences.destroy', $p) }}"
                              onsubmit="return confirm('Delete the profile &quot;{{ addslashes($p->name) }}&quot;? Your past results will stay in History.')">@csrf @method('DELETE')
                            <button class="rm-btn rm-btn-danger rm-btn-sm" aria-label="Delete {{ $p->name }}"><x-icon name="trash" :size="15" /></button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $preferences->links() }}</div>
@endif
@endsection
