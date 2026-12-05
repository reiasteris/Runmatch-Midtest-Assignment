@props(['card'])
@php
    $tone = $card['category_tone'];
    $x = $card['explain'];
@endphp
<article class="rm-result" aria-labelledby="shoe-{{ $card['id'] }}">
    <div class="media">
        <span class="rm-rank">#{{ $card['rank'] }}</span>
        <span class="rm-percent" title="Matching score {{ number_format($card['score'], 1) }} out of 100">{{ $card['percent'] }}% match</span>
        <x-shoe-image :src="$card['image']" :alt="$card['brand'] . ' ' . $card['model']" />
    </div>
    <div class="body">
        <div class="top">
            <div>
                <span class="rm-brandname">{{ $card['brand'] }}</span>
                <h3 class="rm-model" id="shoe-{{ $card['id'] }}">{{ $card['model'] }}</h3>
                <span class="rm-pill mt-1 {{ $tone === 'orange' ? 'rm-pill--orange' : ($tone === 'blue' ? 'rm-pill--blue' : '') }}">{{ $card['category'] }}</span>
            </div>
            <div class="rm-price text-end">
                {{ \App\Models\Shoe::formatPrice($card['price']) }}
                <small>MSRP, approx.</small>
            </div>
        </div>

        <div class="rm-meter" aria-hidden="true"><span style="width: {{ $card['percent'] }}%"></span></div>

        <dl class="rm-specs mb-0">
            @foreach ($card['specs'] as $spec)
                <div><dt>{{ $spec['label'] }}</dt><dd>{{ $spec['value'] }}</dd></div>
            @endforeach
        </dl>

        <p class="rm-why">{{ $x['summary'] }}</p>

        <details class="rm-details">
            <summary>See how it matched <x-icon name="chevron-down" :size="16" /></summary>
            <ul class="rm-criteria">
                @foreach ($x['criteria'] as $c)
                    <li>
                        <span class="rm-status rm-status--{{ $c['status'] }}">{{ $c['status_label'] }}</span>
                        <span><span class="what">{{ $c['label'] }}</span><span class="says">{{ $c['text'] }}</span></span>
                    </li>
                @endforeach
            </ul>
            @if ($x['skipped'])
                <p class="rm-skipped">Not evaluated, because you had no preference: {{ strtolower(implode(', ', $x['skipped'])) }}.</p>
            @endif
        </details>

        <div class="actions">
            @if ($card['detail_url'])
                <a href="{{ $card['detail_url'] }}" class="rm-btn rm-btn-dark rm-btn-sm">View details <x-icon name="arrow-right" :size="15" /></a>
            @else
                <span class="rm-small rm-muted">This shoe has since been removed from the catalog.</span>
            @endif
            @if ($card['store_url'])
                <a href="{{ $card['store_url'] }}" class="rm-btn rm-btn-outline rm-btn-sm" target="_blank" rel="noopener noreferrer nofollow">Visit store <x-icon name="external" :size="15" /></a>
            @endif
        </div>
    </div>
</article>
