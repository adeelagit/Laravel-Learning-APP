@props([
    'id' => null,
    'name' => '',
    'required' => false,
    'options' => [],
    'value' => '',
    'placeholder' => '-- Select --'
])

<select
    id="{{ $id ?? $name }}"
    name="{{ $name }}"
    {{ $required ? 'required' : '' }}
    {!! $attributes->merge([
        'class' => 'block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm'
    ]) !!}
>
    <option value="">{{ $placeholder }}</option>

    @foreach ($options as $key => $label)
        <option value="{{ $key }}" {{ $value == $key ? 'selected' : '' }}>{{ $label }}</option>
    @endforeach
</select>


