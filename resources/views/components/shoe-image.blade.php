@props(['src' => null, 'alt' => ''])
{{-- Neutral frame; a shoe icon shows when there is no image or when the image fails to load. --}}
<div {{ $attributes->class(['rm-shoe-img']) }}>
    <x-icon name="shoe" :size="44" />
    @if ($src)
        <img src="{{ $src }}" alt="{{ $alt }}" loading="lazy" decoding="async" referrerpolicy="no-referrer" onerror="this.remove()">
    @endif
</div>
