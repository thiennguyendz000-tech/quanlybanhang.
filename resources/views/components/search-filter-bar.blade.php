@props([
    'placeholder' => 'Tìm kiếm...',
    'name' => 'search',
    'value' => '',
    'id' => 'search-input',
])

<div {{ $attributes->merge(['class' => 'bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm mb-6 flex gap-3']) }}>
  <!-- Search Input với Icon tích hợp -->
  <div class="relative flex-1">
    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
      </svg>
    </span>
    <input type="text" 
           name="{{ $name }}" 
           id="{{ $id }}"
           value="{{ $value }}"
           placeholder="{{ $placeholder }}" 
           class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-indigo-500">
  </div>
  
  <!-- Filter Dropdown (nếu cần) -->
  @if (isset($slot) && trim($slot) !== '')
    {{ $slot }}
  @endif
</div>
