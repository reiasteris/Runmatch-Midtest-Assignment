@extends('layouts.app')
@section('title', 'Brands')
@section('content')
<x-page-header title="Brands" subtitle="Brands group the shoes in the catalog. A brand can only be deleted once it has no shoes.">
    <a href="{{ route('admin.brands.create') }}" class="rm-btn rm-btn-primary"><x-icon name="plus" :size="16" /> Add brand</a>
</x-page-header>

@if ($brands->isEmpty())
    <x-empty-state icon="layers" title="No brands yet" text="Add a brand first, then you can add shoes to it.">
        <a href="{{ route('admin.brands.create') }}" class="rm-btn rm-btn-primary">Add brand</a>
    </x-empty-state>
@else
    <div class="rm-card"><div class="rm-table-wrap">
        <table class="rm-table">
            <thead><tr><th>Name</th><th class="num">Shoes</th><th class="actions"><span class="rm-sr">Actions</span></th></tr></thead>
            <tbody>
            @foreach ($brands as $b)
                <tr>
                    <td class="fw-semibold">{{ $b->name }}</td>
                    <td class="num">{{ $b->shoes_count }}</td>
                    <td class="actions">
                        <a href="{{ route('admin.shoes.index', ['brand_id' => $b->id]) }}" class="rm-btn rm-btn-ghost rm-btn-sm">View shoes</a>
                        <a href="{{ route('admin.brands.edit', $b) }}" class="rm-btn rm-btn-outline rm-btn-sm"><x-icon name="pencil" :size="14" /> Edit</a>
                        <form method="POST" action="{{ route('admin.brands.destroy', $b) }}"
                              onsubmit="return confirm('Delete the brand {{ addslashes($b->name) }}?')">@csrf @method('DELETE')
                            <button class="rm-btn rm-btn-danger rm-btn-sm" aria-label="Delete {{ $b->name }}"><x-icon name="trash" :size="14" /></button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div></div>
    <div class="mt-4">{{ $brands->links() }}</div>
@endif
@endsection
