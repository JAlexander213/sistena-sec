<div class="bg-white rounded shadow p-5">
    @isset($header)
        <div class="text-lg font-semibold mb-4 border-b pb-2">
            {{ $header }}
        </div>
    @endisset

    {{ $slot }}
</div>
