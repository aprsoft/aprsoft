@props([
    'pdfType',  
    'pdfData',   
    'isPrint' => false, 
])



<form method="POST" action="{{ route('pdf.generate') }}" class="inline-block" target="_blank">
    @csrf

    <input type="hidden" name="pdfType" value="{{ $pdfType }}">
    <input type="hidden" name="pdfData" value="{{ $pdfData->toJson() }}">
    <input type="hidden" name="isPrint" value="{{ $isPrint ? '1' : '0' }}">

    <button type="submit"
        class="flex items-center justify-center w-32 px-6 py-2 rounded hover:brightness-90 transition duration-200 bg-gray-600 text-white">

        @if ($isPrint)
            <x-heroicon-o-printer class="w-6 h-6" />
        @else
            <x-heroicon-o-arrow-down-tray class="w-6 h-6" />
        @endif

    </button>
</form>

