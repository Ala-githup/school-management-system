
@props([
    'type' => 'submit'
])

<button
    type="{{ $type }}"
    class="px-4 py-2 bg-blue-600 text-white rounded-md"
>
    {{ $slot }}
</button> 