@props([
    'name' => 'q',
    'label' => 'Cari',
    'placeholder' => 'Cari...',
    'value' => null,
    'hidden' => [],
])

@php
    $id = $attributes->get('id', $name);
@endphp

<form {{ $attributes->class(['search-form']) }} method="GET" role="search">
    @foreach ($hidden as $key => $val)
        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
    @endforeach

    <label for="{{ $id }}" class="sr-only">{{ $label }}</label>
    <div class="input-group">
        <span class="input-group-text" aria-hidden="true"><x-icon name="search" :size="17" /></span>
        <input
            type="text"
            id="{{ $id }}"
            name="{{ $name }}"
            class="form-control"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            autocomplete="off"
        >
    </div>
</form>
