@if($this->canRetry($row))
<button
    class="bg-blue-600 text-white px-2 py-1 rounded"
    wire:click="$dispatch('retryMail', { id: {{ $row->id }} })"
>
    Reintentar
</button>
@endif
