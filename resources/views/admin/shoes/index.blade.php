@extends('layouts.app')
@section('title', 'Manage shoes')
@section('content')
<x-page-header title="Shoes" subtitle="Add, edit and tidy up the catalog.">
    <a href="{{ route('admin.shoes.create') }}" class="rm-btn rm-btn-primary"><x-icon name="plus" :size="16" /> Add shoe</a>
</x-page-header>

<form method="GET" class="rm-card rm-filterbar" role="search" aria-label="Search and filter shoes">
    <div class="search">
        <label class="rm-sr" for="q">Search by model or brand</label>
        <input type="search" id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search model or brand">
    </div>
    <div>
        <label class="rm-sr" for="brand_id">Brand</label>
        <select name="brand_id" id="brand_id" class="form-select"><option value="">All brands</option>
            @foreach ($brands as $b)<option value="{{ $b->id }}" @selected((string) request('brand_id') === (string) $b->id)>{{ $b->name }}</option>@endforeach
        </select>
    </div>
    <div>
        <label class="rm-sr" for="category">Category</label>
        <select name="category" id="category" class="form-select"><option value="">All categories</option>
            @foreach (\App\Models\Shoe::CATEGORIES as $c)<option value="{{ $c }}" @selected(request('category') === $c)>{{ $c }}</option>@endforeach
        </select>
    </div>
    <div>
        <label class="rm-sr" for="image">Image</label>
        <select name="image" id="image" class="form-select">
            <option value="">Any image status</option>
            <option value="missing" @selected(request('image') === 'missing')>No image yet</option>
            <option value="has" @selected(request('image') === 'has')>Has an image</option>
        </select>
    </div>
    <button class="rm-btn rm-btn-dark">Filter</button>
    @if (request()->hasAny(['q', 'brand_id', 'category', 'image']))
        <a href="{{ route('admin.shoes.index') }}" class="rm-btn rm-btn-ghost">Reset</a>
    @endif
</form>

@if ($shoes->isEmpty())
    <x-empty-state icon="search" title="No shoes found" text="Nothing matches those filters. Reset them, or add a new shoe to the catalog.">
        <a href="{{ route('admin.shoes.index') }}" class="rm-btn rm-btn-outline">Reset filters</a>
        <a href="{{ route('admin.shoes.create') }}" class="rm-btn rm-btn-primary">Add shoe</a>
    </x-empty-state>
@else
    <p class="rm-resultcount" role="status">{{ $shoes->total() }} {{ $shoes->total() === 1 ? 'shoe' : 'shoes' }}</p>
    <div class="rm-card"><div class="rm-table-wrap">
        <table class="rm-table">
            <thead><tr><th>Shoe</th><th>Category</th><th class="num">Weight</th><th class="num">Drop</th><th class="num">Stack</th><th>Carbon</th><th class="num">Price</th><th>Image</th><th class="actions"><span class="rm-sr">Actions</span></th></tr></thead>
            <tbody>
            @foreach ($shoes as $s)
                <tr>
                    <td>
                        <div class="rm-shoecell">
                            <x-shoe-image class="rm-shoe-img--thumb" :src="$s->imageSrc()" :alt="''" />
                            <div><a href="{{ route('shoes.show', $s) }}">{{ $s->model }}</a><div class="rm-small rm-muted">{{ $s->brand->name }}</div></div>
                        </div>
                    </td>
                    <td>{{ $s->category }}</td>
                    <td class="num">{{ $s->weight_g !== null ? \App\Models\Shoe::num($s->weight_g) . ' g' : '-' }}</td>
                    <td class="num">{{ $s->heel_drop_mm !== null ? \App\Models\Shoe::num($s->heel_drop_mm) . ' mm' : '-' }}</td>
                    <td class="num">{{ $s->stack_height_mm !== null ? \App\Models\Shoe::num($s->stack_height_mm) . ' mm' : '-' }}</td>
                    <td>{{ $s->has_carbon_plate ? 'Yes' : 'No' }}</td>
                    <td class="num text-nowrap">{{ $s->priceLabel() }}</td>
                    <td>@if ($s->imageSrc())<span class="rm-pill rm-pill--lime">Added</span>@else<span class="rm-pill">Missing</span>@endif</td>
                    <td class="actions">
                        <a href="{{ route('admin.shoes.edit', $s) }}" class="rm-btn rm-btn-outline rm-btn-sm"><x-icon name="pencil" :size="14" /> Edit</a>
                        <form method="POST" action="{{ route('admin.shoes.destroy', $s) }}"
                              onsubmit="return confirm('Delete {{ addslashes($s->brand->name . ' ' . $s->model) }}? Past recommendations keep their saved copy of this shoe.')">@csrf @method('DELETE')
                            <button class="rm-btn rm-btn-danger rm-btn-sm" aria-label="Delete {{ $s->model }}"><x-icon name="trash" :size="14" /></button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div></div>
    <div class="mt-4">{{ $shoes->links() }}</div>
@endif
@endsection
