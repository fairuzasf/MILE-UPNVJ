@props(['active' => false])

<a {{ $attributes->merge([
    'class' => 'nav-mobile w-full text-left text-gray-700' . ($active ? ' aktif' : ''),
]) }}>
    {{ $slot }}
</a>
