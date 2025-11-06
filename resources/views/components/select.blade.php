@props([
  'label' => null,
  'name',
  'options' => [], // [value => label]
  'value' => '',
  'required' => false,
  'hint' => null,
])
@php
  $id = $attributes->get('id', $name);
  $error = $errors->first($name);
  $hintId = $hint ? $id.'-hint' : null;
  $errId = $error ? $id.'-error' : null;
@endphp
<div {{ $attributes->only('class') }}>
  @if($label)
    <label class="block text-sm font-medium text-slate-700 dark:text-slate-100" for="{{ $id }}">{{ $label }} @if($required)<span class="text-red-600">*</span>@endif</label>
  @endif
  <select
    id="{{ $id }}"
    name="{{ $name }}"
    @if($required) required @endif
    aria-invalid="{{ $error ? 'true' : 'false' }}"
    @if($hintId) aria-describedby="{{ $hintId }}" @endif
    @if($errId) aria-errormessage="{{ $errId }}" @endif
    {{ $attributes->except(['class','id'])->merge(['class' => 'mt-1 block w-full rounded-2xl shadow-sm ring-1 ring-slate-200 dark:ring-slate-700 focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-500 focus:outline-none px-3 py-2 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100']) }}
  >
    {{ $slot }}
    @foreach($options as $optValue => $optLabel)
      <option value="{{ $optValue }}" @selected(old($name, $value)==$optValue)>{{ $optLabel }}</option>
    @endforeach
  </select>
  @if($hint)
    <p id="{{ $hintId }}" class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $hint }}</p>
  @endif
  @if($error)
    <p id="{{ $errId }}" class="text-xs text-red-600 mt-1">{{ $error }}</p>
  @endif
</div>
