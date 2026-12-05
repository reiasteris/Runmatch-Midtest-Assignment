@props(['icon' => 'shoe', 'title', 'text' => null])
<div class="rm-empty">
    <div class="icon"><x-icon :name="$icon" :size="26" /></div>
    <h3>{{ $title }}</h3>
    @if ($text)<p>{{ $text }}</p>@endif
    <div class="rm-actions justify-content-center">{{ $slot }}</div>
</div>
