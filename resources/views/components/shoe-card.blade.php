@props(['shoe'])
<a href="{{ route('shoes.show', $shoe) }}" class="rm-shoe-card">
    <div class="media">
        <x-shoe-image :src="$shoe->imageSrc()" :alt="$shoe->brand->name . ' ' . $shoe->model" />
    </div>
    <div class="body">
        <span class="rm-brandname">{{ $shoe->brand->name }}</span>
        <h3 class="rm-model">{{ $shoe->model }}</h3>
        <div class="d-flex flex-wrap gap-1">
            @php $tone = \App\Models\Shoe::categoryTone($shoe->category); @endphp
            <span class="rm-pill {{ $tone === 'orange' ? 'rm-pill--orange' : ($tone === 'blue' ? 'rm-pill--blue' : '') }}">{{ $shoe->category }}</span>
            @if ($shoe->has_carbon_plate)<span class="rm-pill rm-pill--outline">Carbon plate</span>@endif
        </div>
        <div class="meta">
            <span>{{ $shoe->weight_g !== null ? \App\Models\Shoe::num($shoe->weight_g) . ' g' : 'Weight not listed' }}</span>
            <span class="rm-price">{{ $shoe->priceLabel() }}</span>
        </div>
    </div>
</a>
