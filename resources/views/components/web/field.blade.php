@props([
    'name',
    'label',
    'type' => 'text',
    'id' => null,
    'value' => null,
    'placeholder' => null,
    'autocomplete' => null,
    'required' => false,
    'autofocus' => false,
    'errorBag' => 'default',
    'toggle' => false,
])

@php
    $fieldId = $id ?: $name;
    $error = $errors->getBag($errorBag)->first($name);
    $current = $value ?? old($name);
@endphp

<div class="v-field">
    <label class="v-label" for="{{ $fieldId }}">{{ $label }}</label>
    @if ($toggle)
        <div class="v-control">
            <input
                id="{{ $fieldId }}"
                type="{{ $type }}"
                name="{{ $name }}"
                value="{{ $type === 'password' ? '' : $current }}"
                class="v-input {{ $error ? 'is-invalid' : '' }}"
                @if ($placeholder) placeholder="{{ $placeholder }}" @endif
                @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
                @if ($required) required @endif
                @if ($autofocus) autofocus @endif
                {{ $attributes }}
            >
            <button type="button" class="v-toggle" data-password-toggle="#{{ $fieldId }}"
                    data-show-label="{{ __('auth.show_password') }}" data-hide-label="{{ __('auth.hide_password') }}"
                    aria-label="{{ __('auth.show_password') }}">
                <i class="bi bi-eye" aria-hidden="true"></i>
            </button>
        </div>
    @elseif ($type === 'textarea')
        <textarea
            id="{{ $fieldId }}"
            name="{{ $name }}"
            class="v-input {{ $error ? 'is-invalid' : '' }}"
            @if ($placeholder) placeholder="{{ $placeholder }}" @endif
            @if ($required) required @endif
            {{ $attributes }}
        >{{ $current }}</textarea>
    @elseif ($type === 'select')
        <select
            id="{{ $fieldId }}"
            name="{{ $name }}"
            class="v-input {{ $error ? 'is-invalid' : '' }}"
            @if ($required) required @endif
            {{ $attributes }}
        >{{ $slot }}</select>
    @else
        <input
            id="{{ $fieldId }}"
            type="{{ $type }}"
            name="{{ $name }}"
            value="{{ $current }}"
            class="v-input {{ $error ? 'is-invalid' : '' }}"
            @if ($placeholder) placeholder="{{ $placeholder }}" @endif
            @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @if ($required) required @endif
            @if ($autofocus) autofocus @endif
            {{ $attributes }}
        >
    @endif
    @if ($error)
        <p class="v-error">{{ $error }}</p>
    @endif
</div>
