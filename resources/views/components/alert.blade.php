@props(['type' => 'info', 'message' => ''])
@php
  $map = [
    'success' => ['bg' => 'bg-green-50', 'text' => 'text-green-700', 'emoji' => '✅'],
    'error'   => ['bg' => 'bg-red-50',   'text' => 'text-red-700',   'emoji' => '⛔'],
    'info'    => ['bg' => 'bg-blue-50',  'text' => 'text-blue-700',  'emoji' => 'ℹ️'],
  ];
  $cfg = $map[$type] ?? $map['info'];
@endphp
<div {{ $attributes->merge(['class' => "rounded-2xl shadow-sm ring-1 ring-slate-200 {$cfg['bg']} {$cfg['text']} p-3 flex items-start gap-2"]) }}>
  <span aria-hidden="true">{{ $cfg['emoji'] }}</span>
  <div class="text-sm">{{ $message ?: $slot }}</div>
</div>
