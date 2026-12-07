{{-- Mobile-only sticky call bar. The spacer keeps the bar from covering the end of the page;
     the bar is position:fixed, so it causes no layout shift. --}}
<div class="h-16 md:hidden" aria-hidden="true"></div>
<div id="mobile-call-bar" class="md:hidden fixed inset-x-0 bottom-0 z-40 bg-slate-900/95 backdrop-blur border-t border-white/10 px-3 py-2">
    <a href="tel:+15097977999" class="flex items-center justify-center gap-2 w-full h-12 rounded-xl bg-gradient-to-r from-red-600 to-red-700 text-white font-semibold text-base shadow-lg shadow-red-600/25" aria-label="Call Spokane Towing at (509) 797-7999">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
        </svg>
        <span>Call for a Tow: (509) 797-7999</span>
    </a>
</div>
