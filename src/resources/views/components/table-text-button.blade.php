<button {{ $attributes->merge([
    'type' => 'button',
    'class' => 'text-sm font-medium text-gray-900 hover:underline text-left transition-colors'
]) }}>
    {{ $slot }}
</button>
