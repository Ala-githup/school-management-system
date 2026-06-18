@props([
    'label',
    'name',
    'type' => 'text',
    'value' => '',
])

<div class="mb-4">

    <label class="block mb-1 font-medium">
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->merge([
            'class' => '
    w-full
    border border-gray-400
    bg-transparent
    rounded-md px-3 py-2
    focus:border-blue-500 focus:ring-2 focus:ring-blue-200
'
        ]) }}
    >

    <x-form.error :name="$name" />

</div>