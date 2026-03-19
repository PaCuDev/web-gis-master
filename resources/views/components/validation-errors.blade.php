@if ($errors->any())
    <div {{ $attributes }}>
        <h2 class="text-sm text-red-600">Mensaje de Error:</h2>
        <ul class="mt-3 list-disc list-inside text-xs text-red-600">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
