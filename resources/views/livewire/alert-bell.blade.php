<a href="{{ route('alerts.index') }}" class="relative block p-2">
    @if($count > 0)
        {{-- Campana roja sólida cuando hay alertas --}}
        <x-heroicon-s-bell class="w-6 h-6 text-red-600" />
    @else
        {{-- Campana normal gris cuando no hay --}}
        <x-heroicon-o-bell class="w-6 h-6 text-gray-700" />
    @endif
</a>
