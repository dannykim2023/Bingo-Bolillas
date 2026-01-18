@props(['active'])

{{-- Clases para el enlace ACTIVO (fondo morado/índigo) --}}
@php
$classes = ($active ?? false)
            ? 'flex items-center px-4 py-2 mt-2 text-white bg-indigo-600 rounded-lg shadow-md'
            : 'flex items-center px-4 py-2 mt-2 text-gray-300 rounded-lg hover:bg-gray-700 transition duration-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>