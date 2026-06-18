@props([
    'label',
    'name',
    'options' => [],
    'value' => '',
])

<div class="mb-4">

    <label class="block mb-1 font-medium">
        {{ $label }}
    </label>

    <select
        name="{{ $name }}"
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
<option value="">Select {{ $label }}</option>
        @foreach($options as $key => $text)

            <option
                value="{{ $key }}"
                @selected(old($name, $value) == $key)
            >
                {{ $text }}
            </option>

        @endforeach

    </select>

    <x-form.error :name="$name" />

</div>