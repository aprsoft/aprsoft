<div>
    @if ($errors->any())
        <div {{ $attributes->merge(['class' => 'mb-4 p-4 bg-red-600 text-white rounded shadow']) }}>
            <ul class="list-disc ml-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>