@props([
    'title',
    'value',
    'trend' => null,
    'trendColor' => 'text-emerald-600',
    'subtitle' => null,
    'iconBg' => 'bg-indigo-50',
    'iconColor' => 'text-indigo-600',
])

<div {{ $attributes->merge(['class' => 'bg-white p-5 rounded-xl border border-slate-200/80 shadow-sm flex justify-between items-start']) }}>
  <div>
    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $title }}</p>
    <h3 class="text-2xl font-bold text-slate-900 mt-2">{{ $value }}</h3>
    @if ($trend)
      <p class="text-xs {{ $trendColor }} mt-1 font-medium">{{ $trend }}</p>
    @elseif ($subtitle)
      <p class="text-xs text-slate-500 mt-1 font-medium">{{ $subtitle }}</p>
    @endif
  </div>
  @if (isset($icon))
    <div class="p-2.5 {{ $iconBg }} {{ $iconColor }} rounded-lg">
      {{ $icon }}
    </div>
  @endif
</div>
