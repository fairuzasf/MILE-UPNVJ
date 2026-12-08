@props(['active' => false])

<a {{ $attributes->merge([
    'class' => 'nav-mkwk inline-flex h-full shrink-0 items-center whitespace-nowrap px-2 text-sm text-gray-700'
        . ($active ? ' aktif' : ''),
]) }}>
    {{ $slot }}
</a>
