@props([
    'route',
])

<a href="{{ route($route) ?? url()->previous() }}"
        class="flex items-center justify-center w-32 px-6 py-2 rounded hover:brightness-90 transition duration-200 bg-gray-400 text-white">

    <x-heroicon-o-arrow-left class="w-5 h-5" />

</a>

