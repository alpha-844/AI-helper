@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm', 'style' => 'color: var(--text-secondary, #8a9ab0);']) }}>
    {{ $value ?? $slot }}
</label>
