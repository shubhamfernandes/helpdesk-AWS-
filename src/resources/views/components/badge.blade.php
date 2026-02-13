@props(['class' => ''])

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-sm font-medium ' . $class
]) }}>
    {{ $slot }}
</span>
