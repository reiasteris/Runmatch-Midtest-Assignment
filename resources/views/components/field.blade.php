@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'required' => false, 'optional' => false, 'step' => null, 'placeholder' => null, 'autocomplete' => null])
@php $describedBy = $hint ? $name . '-hint' : null; @endphp
<div {{ $attributes->class(['rm-field']) }}>
    <label for="{{ $name }}" class="rm-label">{{ $label }}@if ($required)<span class="rm-req" aria-hidden="true">*</span><span class="rm-sr"> (required)</span>@elseif ($optional)<span class="rm-opt">optional</span>@endif</label>
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
           @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
           @if ($step) step="{{ $step }}" @endif
           @if ($placeholder) placeholder="{{ $placeholder }}" @endif
           @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
           @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
           @required($required)
           class="form-control @error($name) is-invalid @enderror">
    @if ($hint)<div class="rm-hint" id="{{ $describedBy }}">{{ $hint }}</div>@endif
    @error($name)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
</div>
