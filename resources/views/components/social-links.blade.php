@props(['variant' => 'hero'])

@php
    $links = \App\Support\SocialLinks::all();
@endphp

@if (count($links) > 0)
    <div {{ $attributes->class(['flex gap-2' => $variant === 'hero', 'flex gap-3' => $variant === 'footer', 'flex gap-1.5' => $variant === 'byline']) }}>
        @foreach ($links as $link)
            @if ($variant === 'footer')
                <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $link['label'] }}"
                   class="w-10 h-10 rounded-[10px] border border-stone-800 grid place-items-center text-stone-400 hover:text-white hover:border-stone-500 hover:-translate-y-[3px] transition">
                    <i class="{{ $link['icon'] }} text-lg"></i>
                </a>
            @elseif ($variant === 'byline')
                <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $link['label'] }}"
                   class="w-7 h-7 grid place-items-center rounded-full border-2 border-[#1C1B22] bg-white text-[#1C1B22] shadow-[2px_2px_0_#1C1B22] transition-transform hover:-translate-y-0.5">
                    <i class="{{ $link['icon'] }} text-xs"></i>
                </a>
            @else
                <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $link['label'] }}"
                   class="w-11 h-11 grid place-items-center rounded-full border-[2.5px] border-[#1C1B22] bg-white text-[#1C1B22] shadow-[3px_3px_0_#1C1B22] transition-transform hover:-translate-y-0.5">
                    <i class="{{ $link['icon'] }}"></i>
                </a>
            @endif
        @endforeach
    </div>
@endif
