<div class="w-full min-w-0">
    <label class="block text-sm mb-2">
        Ubicación
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2">

        {{-- REGION --}}
        <select
            wire:model.live="location.region_id"
            class="w-full min-w-0 rounded-lg border-gray-300 shadow-sm
                   focus:border-indigo-500 focus:ring-indigo-500
                   disabled:bg-gray-100 disabled:text-gray-500"
        >
            <option value="">Región</option>
            @foreach($regions as $region)
                <option value="{{ $region->id }}">{{ $region->name }}</option>
            @endforeach
        </select>

        {{-- PROVINCIA --}}
        @if($location->get('region_id'))
            <select
                wire:model.live="location.province_id"
                class="w-full min-w-0 rounded-lg border-gray-300 shadow-sm
                       focus:border-indigo-500 focus:ring-indigo-500"
            >
                <option value="">Provincia</option>
                @foreach($provinces as $province)
                    <option value="{{ $province->id }}">{{ $province->name }}</option>
                @endforeach
            </select>
        @endif

        {{-- COMUNA --}}
        @if($location->get('province_id'))
            <select
                wire:model.live="location.commune_id"
                class="w-full min-w-0 rounded-lg border-gray-300 shadow-sm
                       focus:border-indigo-500 focus:ring-indigo-500"
            >
                <option value="">Comuna</option>
                @foreach($communes as $commune)
                    <option value="{{ $commune->id }}">{{ $commune->name }}</option>
                @endforeach
            </select>
        @endif

        {{-- LOCALIDAD --}}
        @if($location->get('commune_id') && $localities->isNotEmpty())
            <select
                wire:model.live="location.locality_id"
                class="w-full min-w-0 rounded-lg border-gray-300 shadow-sm
                       focus:border-indigo-500 focus:ring-indigo-500"
            >
                <option value="">Localidad</option>
                @foreach($localities as $locality)
                    <option value="{{ $locality->id }}">{{ $locality->name }}</option>
                @endforeach
            </select>
        @endif

        {{-- SECTOR --}}
        @if($location->get('locality_id') && $sectors->isNotEmpty())
            <select
                wire:model.live="location.sector_id"
                class="w-full min-w-0 rounded-lg border-gray-300 shadow-sm
                       focus:border-indigo-500 focus:ring-indigo-500"
            >
                <option value="">Sector</option>
                @foreach($sectors as $sector)
                    <option value="{{ $sector->id }}">{{ $sector->name }}</option>
                @endforeach
            </select>
        @endif

    </div>
</div>
