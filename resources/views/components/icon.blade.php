@props(['name'])
<svg {{ $attributes->class(['icon']) }} viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($name)
        @case('phone')
            <path fill="currentColor" stroke="none" d="M6.25 2.3c.84-.17 1.42.18 1.78 1.01l1.79 4.25a1.61 1.61 0 0 1-.37 1.85L7.72 11a15.7 15.7 0 0 0 5.33 5.33l1.67-1.83c.44-.48 1.16-.57 1.75-.31l4.28 1.82c.78.33 1.17.99 1.01 1.78l-.54 2.66A2.06 2.06 0 0 1 19.2 22C10.36 22 2 13.67 2 4.8c0-.94.63-1.79 1.6-1.98z"/>
            @break
        @case('chevron')<path d="m6 9 6 6 6-6"/>@break
        @case('arrow')<path d="M4 12h16m-7-7 7 7-7 7"/>@break
        @case('down')<path d="M12 4v16m-7-7 7 7 7-7"/>@break
        @case('back')<path d="M20 12H4m7-7-7 7 7 7"/>@break
        @case('menu')<path d="M3 5h18M3 12h18M3 19h18"/>@break
        @case('close')<path d="m5 5 14 14M5 19 19 5"/>@break
        @case('check')<path d="m4 12 5 5L20 6"/>@break
        @case('plus')<path d="M4 12h16M12 4v16"/>@break
        @case('pin')
            <path d="M20 10c0 5.6-8 12-8 12S4 15.6 4 10a8 8 0 0 1 16 0Z"/>
            <circle cx="12" cy="10" r="2.8"/>
            @break
        @case('destination')
            <path d="M6 21V4c4-4 8 3 14-1v11c-6 4-10-3-14 1"/>
            @break
        @case('location')
            <circle cx="12" cy="12" r="7.7"/><circle cx="12" cy="12" r="2.8" fill="currentColor" stroke="none"/>
            <path d="M12 1v3m0 16v3M1 12h3m16 0h3"/>
            @break
        @case('bolt')
            <path fill="currentColor" stroke-width="1.45" d="M13.5 1.5 3.8 14h7.1L10 22.5 20.2 10H13z"/>
            @break
        @case('user')
            <circle cx="12" cy="7.5" r="4.25"/><path d="M4.25 21v-1.5a5 5 0 0 1 5-5h5.5a5 5 0 0 1 5 5V21"/>
            @break
        @case('clock')
            <circle cx="12" cy="12" r="9.5"/><path d="M12 6.5V12l3.8 2.6"/>
            @break
        @case('shield')
            <path d="M12 2c-2 1.8-5.5 3-8 3v6c0 5.7 4.2 9.3 8 11 3.8-1.7 8-5.3 8-11V5c-2.5 0-6-1.2-8-3Z"/>
            <path d="m8.8 11.6 2.3 2.3 4.4-4.6"/>
            @break
        @case('tag')
            <path d="M11.5 3H3v8.5l9.4 9.4a1.9 1.9 0 0 0 2.7 0l5.8-5.8a1.9 1.9 0 0 0 0-2.7Z"/>
            <circle cx="7.5" cy="7.5" r="1"/>
            @break
        @case('copy')
            <rect x="8" y="8" width="13" height="13" rx="2"/><path d="M16 5V4a1 1 0 0 0-1-1H5a2 2 0 0 0-2 2v10a1 1 0 0 0 1 1h1"/>
            @break
        @case('edit')
            <path d="m3 21 5-1 13-13-4-4L4 16Z M14 6l4 4"/>
            @break
        @case('search')
            <circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/>
            @break
        @case('info')
            <circle cx="12" cy="12" r="9.5"/><path d="M12 11v5M12 7v.1"/>
            @break
        @case('route')
            <circle cx="5" cy="18" r="3"/><circle cx="19" cy="6" r="3"/>
            <path d="M8 18h10a3 3 0 0 0 0-6H6a3 3 0 0 1 0-6h10"/>
            @break
    @endswitch
</svg>
