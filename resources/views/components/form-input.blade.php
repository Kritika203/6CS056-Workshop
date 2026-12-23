@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false])

@php
    $hasError = $errors->has($name);
@endphp

<div class="space-y-1.5">
    <label for="{{ $name }}" class="block text-sm font-medium text-slate-700">{{ $label }}</label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        @required($required)
        @if($hasError) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
        {{ $attributes->class([
            'block w-full rounded-md border bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-2',
            'border-red-300 focus:border-red-500 focus:ring-red-100' => $hasError,
            'border-slate-300 focus:border-blue-500 focus:ring-blue-100' => !$hasError,
        ]) }}
    >
    @if($hasError)
        <p id="{{ $name }}-error" class="text-sm font-medium text-red-600">{{ $errors->first($name) }}</p>
    @endif
</div>
