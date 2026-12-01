@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-semibold text-emerald-900']) }}>
    {{ $value ?? $slot }}
</label>
