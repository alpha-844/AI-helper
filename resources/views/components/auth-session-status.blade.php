@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm', 'style' => 'color: var(--green-bright, #00e676);']) }}>
        {{ $status }}
    </div>
@endif
