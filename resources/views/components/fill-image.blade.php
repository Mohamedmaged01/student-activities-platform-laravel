{{-- Port of next/image with `fill`: absolutely positioned image covering its relative parent. --}}
@props(['src', 'alt' => '', 'priority' => false, 'sizes' => null])
<img
    {{ $attributes->except(['style']) }}
    @if ($src) src="{{ $src }}" @endif
    alt="{{ $alt }}"
    @if ($sizes) sizes="{{ $sizes }}" @endif
    @if ($priority) fetchpriority="high" @else loading="lazy" @endif
    decoding="async"
    data-nimg="fill"
    style="position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;color:transparent"
/>
