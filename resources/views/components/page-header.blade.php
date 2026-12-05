@props(['title', 'subtitle' => null])
<div class="rm-page-head">
    <div>
        <h1>{{ $title }}</h1>
        @if ($subtitle)<p>{{ $subtitle }}</p>@endif
    </div>
    @if (! $slot->isEmpty())<div class="rm-actions">{{ $slot }}</div>@endif
</div>
