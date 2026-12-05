@props(['name', 'options', 'selected' => null, 'noneLabel' => 'No preference', 'noneHint' => null])
{{-- Radio cards. The first card (empty value) saves as "no preference" (NULL), the same as the old "Any" option. --}}
@php $current = (string) old($name, $selected ?? ''); @endphp
<div class="rm-choices" role="radiogroup" aria-labelledby="{{ $name }}-legend">
    <label class="rm-choice">
        <input type="radio" name="{{ $name }}" value="" @checked($current === '')>
        <span class="rm-choice-body"><strong>{{ $noneLabel }}</strong>@if ($noneHint)<small>{{ $noneHint }}</small>@endif</span>
    </label>
    @foreach ($options as $value => [$title, $hint])
        <label class="rm-choice">
            <input type="radio" name="{{ $name }}" value="{{ $value }}" @checked($current === (string) $value)>
            <span class="rm-choice-body"><strong>{{ $title }}</strong><small>{{ $hint }}</small></span>
        </label>
    @endforeach
</div>
@error($name)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
