<form method="POST"
      action="{{ $formAction() }}"
      class="inline-block"
      @if($shouldOpenNewTab()) target="_blank" @endif>

    @csrf

    {{-- Vista del PDF --}}
    <input type="hidden" name="pdfView" value="{{ $pdfView }}"> 
    
    <input type="hidden" name="pdfData" value="{{ $pdfData }}">

    {{-- Modo --}}
    <input type="hidden" name="pdfAction" value="{{ $pdfAction }}">

    <button type="submit"
        class="flex items-center justify-center w-32 px-6 py-2 rounded hover:brightness-90 transition duration-200 bg-gray-600 text-white">
        {{ $buttonText ?? 'Ejecutar' }}
    </button>
</form>
