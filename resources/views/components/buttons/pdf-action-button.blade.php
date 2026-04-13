<form method="POST"
      action="{{ $actionUrl }}"
      class="inline-block"
      @if($shouldOpenNewTab()) target="_blank" @endif>
    @csrf

    {{-- Vista del PDF --}}
    
    <input type="hidden" name="pdfData" value="{{ $pdfData }}">
    <input type="hidden" name="pdfAction" value="{{ $pdfAction }}">

    <button x-data="{ tooltip: false }"
            @mouseenter="tooltip = true"
            @mouseleave="tooltip = false"
            class="{{ $finalClass }}">
        @if($withIcons && count($icon))
            <div class="flex items-center justify-center gap-2 w-full h-full">
                @foreach($icon as $i)
                    <x-dynamic-component :component="$i" class="w-5 h-5" />
                @endforeach
            </div>
        @else
            {{ $label }}
        @endif

        <span x-show="tooltip"
            class="absolute bg-black text-white text-xs rounded px-2 py-1 -mt-8">
            {{ $label }}
        </span>
    </button>

</form>
