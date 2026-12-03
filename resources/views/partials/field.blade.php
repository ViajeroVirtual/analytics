{{-- Campo de formulario reutilizable: name, label, type, value, placeholder, autocomplete, attributes, bag, class --}}
@php
    $errorBag = $errors->getBag($bag ?? 'default');
    $hasError = $errorBag->has($name);
@endphp
<div class="{{ $class ?? '' }}">
    <label for="{{ $id ?? $name }}" class="form-label">{{ $label }}</label>
    <input
        type="{{ $type ?? 'text' }}"
        id="{{ $id ?? $name }}"
        name="{{ $name }}"
        @if (($type ?? 'text') !== 'password') value="{{ old($name, $value ?? '') }}" @endif
        placeholder="{{ $placeholder ?? '' }}"
        @if (isset($autocomplete)) autocomplete="{{ $autocomplete }}" @endif
        {!! $attributes ?? '' !!}
        @class(['form-input', 'form-input-error' => $hasError])
        @if ($hasError) aria-invalid="true" aria-describedby="{{ $id ?? $name }}-error" @endif
    >
    @if ($hasError)
        <p id="{{ $id ?? $name }}-error" class="form-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $errorBag->first($name) }}</p>
    @endif
</div>
