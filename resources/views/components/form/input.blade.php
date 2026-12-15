@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'hint' => null,
])

@php
    $id = $attributes->get('id', $name);
    $error = $errors->first($name);
    $current = old($name, $value);
    $isPassword = $type === 'password';
    $inputAttributes = $attributes->except(['id', 'data-password-toggle']);
@endphp

<div class="mb-3">
    @if ($label)
        <label for="{{ $id }}" class="form-label">{{ $label }}</label>
    @endif

    @if ($isPassword)
        <div class="pw-field">
            <input
                id="{{ $id }}"
                name="{{ $name }}"
                type="password"
                @if ($error) aria-invalid="true" @endif
                {{ $inputAttributes->class(['form-control', 'is-invalid' => $error]) }}
            >
            <button
                type="button"
                class="pw-toggle"
                data-password-toggle="{{ $id }}"
                aria-controls="{{ $id }}"
                aria-label="Tampilkan password"
                aria-pressed="false"
            >
                <span class="pw-eye"><x-icon name="eye" :size="18" /></span>
                <span class="pw-eye-off"><x-icon name="eye-off" :size="18" /></span>
            </button>
        </div>
    @else
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ $current }}"
            @if ($error) aria-invalid="true" @endif
            {{ $inputAttributes->class(['form-control', 'is-invalid' => $error]) }}
        >
    @endif

    @if ($hint)
        <div class="form-text">{{ $hint }}</div>
    @endif

    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
