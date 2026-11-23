@props([
    'type' => 'text',
    'name' => null,
    'id' => null,
    'label' => null,
    'placeholder' => '',
    'value' => null,
    'error' => null,
    'required' => false,
    'class' => '',
])

@php
    $id = $id ?? $name ?? 'input-' . uniqid();
    $inputClass = 'input ' . $class;
    if ($error) {
        $inputClass .= ' border-red-500 focus:ring-red-500';
    }
@endphp

<div class="w-full">
    @if ($label)
        <label for="{{ $id }}" class="block text-body-sm text-charcoal mb-2 font-medium">
            {{ $label }}
            @if ($required)
                <span class="text-red-500 ml-1" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $id }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        class="{{ $inputClass }}"
        {{ $attributes->merge(['class' => $inputClass]) }}
        @required($required)
        aria-invalid="{{ $error ? 'true' : 'false' }}"
        aria-describedby="{{ $error ? $id . '-error' : '' }}"
    />

    @if ($error)
        <p id="{{ $id }}-error" class="mt-1.5 text-caption text-red-600" role="alert">{{ $error }}</p>
    @endif
</div>