@props(['name', 'label', 'options', 'value' => null, 'required' => false])

@php
    $hasError = $errors->has($name);
    $selectedValue = old($name, $value);
@endphp

<div class="space-y-1.5">
    <label for="{{ $name }}" class="block text-sm font-medium text-slate-700">{{ $label }}</label>
    <select
        id="{{ $name }}"
        name="{{ $name }}"
        @required($required)
        @if($hasError) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
        {{ $attributes->class([
            'block w-full rounded-md border bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none transition focus:ring-2',
            'border-red-300 focus:border-red-500 focus:ring-red-100' => $hasError,
            'border-slate-300 focus:border-blue-500 focus:ring-blue-100' => !$hasError,
        ]) }}
    >
        @foreach($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) $selectedValue === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @if($hasError)
        <p id="{{ $name }}-error" class="text-sm font-medium text-red-600">{{ $errors->first($name) }}</p>
    @endif
</div>
