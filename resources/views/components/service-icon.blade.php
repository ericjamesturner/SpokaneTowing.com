@props(['name'])
<span class="service-art art-{{ $name }}" aria-hidden="true">
    <span class="art-object">
        <picture>
            <source media="(max-width: 485px) and (max-resolution: 2dppx)" srcset="/images/roadside/{{ $name }}-small.webp">
            <img src="/images/roadside/{{ $name }}.webp" alt="" fetchpriority="low">
        </picture>
        @switch ($name)
            @case('truck')
                <span class="beacon"></span>
                @break
            @case('battery')
                <svg class="charge" viewBox="0 0 32 36">
                    <path d="M18 2L5 21H14L11 34L27 15H18L22 2Z"/>
                </svg>
                @break
            @case('tire')
                <svg class="air" viewBox="0 0 32 24">
                    <path d="M30 16L7 4M24 19L3 16M29 22L17 23"/>
                </svg>
                @break
            @case('key')
                <svg class="signal" viewBox="0 0 38 34">
                    <path d="M16 29Q15 23 22 21"/>
                    <path d="M9 28Q8 17 22 13"/>
                    <path d="M2 27Q1 9 22 5"/>
                </svg>
                @break
            @case('gas')
                <span class="fuel-drop"></span>
                @break
            @case('stuck')
                <svg class="snow" viewBox="0 0 100 54">
                    <circle cx="12" cy="36" r="3"/>
                    <circle cx="39" cy="7" r="2.3"/>
                    <circle cx="66" cy="17" r="3.3"/>
                    <circle cx="90" cy="5" r="2.7"/>
                </svg>
                @break
        @endswitch
    </span>
</span>
