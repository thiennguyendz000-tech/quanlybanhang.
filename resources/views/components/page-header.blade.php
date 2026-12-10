@props([
    'breadcrumb' => 'Trang chủ',
    'currentPage' => null,
    'title' => '',
    'subtitle' => null,
])

<div {{ $attributes->merge(['class' => 'flex items-center justify-between mb-6']) }}>
  <div>
    <!-- Breadcrumb -->
    @if ($currentPage || $breadcrumb)
      <p class="text-xs text-slate-500 mb-1">
        @if ($currentPage)
          {!! $breadcrumb !!} / <span class="text-slate-800 font-medium">{{ $currentPage }}</span>
        @else
          {!! $breadcrumb !!}
        @endif
      </p>
    @endif
    <!-- Title -->
    <h1 class="text-2xl font-bold text-slate-900">{{ $title }}</h1>
    <!-- Subtitle -->
    @if ($subtitle)
      <p class="text-sm text-slate-500 mt-1">{{ $subtitle }}</p>
    @endif
  </div>
  <!-- Main Action Button (Nếu có) -->
  @if (isset($action))
    <div>
      {{ $action }}
    </div>
  @endif
</div>
