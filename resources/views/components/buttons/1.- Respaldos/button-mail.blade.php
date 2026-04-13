@props([
    'mailType',  
    'mailData',   
    
])

<form method="POST" action="{{ route('mail.send') }}" class="inline-block" >
    @csrf

    <input type="hidden" name="mailType" value="{{ $mailType }}">
    <input type="hidden" name="mailData" value="{{ $mailData }}">
    

    <button type="submit"
    class="flex items-center justify-center w-32 px-6 py-2 rounded hover:brightness-90 transition duration-200 bg-green-600 text-white">

    <x-heroicon-o-envelope class="w-6 h-6" />

    </button>

</form>

