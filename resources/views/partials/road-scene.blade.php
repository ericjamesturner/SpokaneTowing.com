{{-- Only the first scene is an eager responsive image. Other backgrounds
     download when their corresponding choice is visible. --}}
<div class="road-scene for-{{ $symbol }} scene-{{ $symbol }}"
     @unless ($initial)
        @if ($symbol === 'truck')
            style="--daylight: url('/images/assistance/truck-1961.webp'); --daylight-small: url('/images/assistance/truck-mobile-780.webp')"
        @else
            style="--daylight: url('/images/assistance/{{ $symbol }}-1656.webp'); --daylight-small: url('/images/assistance/{{ $symbol }}-906.webp')"
        @endif
     @endunless>
    @if ($initial && $symbol === 'truck')
        <picture>
            <source media="(max-width: 919px)" type="image/avif"
                    srcset="/images/assistance/truck-mobile-780.avif 780w, /images/assistance/truck-mobile-1134.avif 1134w"
                    sizes="100vw" width="780" height="780">
            <source media="(max-width: 919px)"
                    srcset="/images/assistance/truck-mobile-780.webp 780w, /images/assistance/truck-mobile-1134.webp 1134w"
                    sizes="100vw" width="780" height="780">
            <source type="image/avif" srcset="/images/assistance/truck-1270.avif 1270w, /images/assistance/truck-1961.avif 1961w" sizes="84vw">
            <img src="/images/assistance/truck-1270.webp" alt="" width="1961" height="802"
                 srcset="/images/assistance/truck-1270.webp 1270w, /images/assistance/truck-1961.webp 1961w"
                 sizes="86vw" fetchpriority="high">
        </picture>
    @elseif ($initial)
        <img src="/images/assistance/{{ $symbol }}-906.webp" alt="" width="1656" height="720"
             srcset="/images/assistance/{{ $symbol }}-906.webp 906w, /images/assistance/{{ $symbol }}-1656.webp 1656w"
             sizes="(max-width: 919px) 120vw, 86vw" fetchpriority="high">
    @endif
    @if ($symbol === 'truck')
        <span class="lightbar"></span>
    @endif
</div>
