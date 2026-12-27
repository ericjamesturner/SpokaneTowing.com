const menus = document.querySelectorAll('[data-nav-menu]');

function closeMenus(event) {
    for (const menu of menus) {
        if (!menu.open) continue;
        if (event.key === 'Escape') {
            menu.open = false;
            menu.querySelector('summary').focus();
        } else if (!menu.contains(event.target) || (event.type === 'click' && event.target.closest('a'))) {
            menu.open = false;
        }
    }
}
document.addEventListener('click', closeMenus);
document.addEventListener('focusin', closeMenus);
document.addEventListener('keydown', event => {
    if (event.key === 'Escape') closeMenus(event);
});

// Keep one phone action in reach while avoiding a second bar over the hero.
const header = document.querySelector('.home-nav');
const dial = document.querySelector('.dial a');
const bar = document.querySelector('#mobile-call-bar');
if (bar && 'IntersectionObserver' in window && CSS.supports('selector(:has(input))')) {
    const visibleCalls = new Set();
    const observer = new IntersectionObserver(entries => {
        for (const { target, intersectionRatio } of entries) {
            if (intersectionRatio >= .75) visibleCalls.add(target);
            else visibleCalls.delete(target);
        }
        header?.classList.toggle('dial-visible', visibleCalls.has(dial));
        bar.hidden = visibleCalls.size > 0;
        document.documentElement.classList.add('call-bar-ready');
    }, { rootMargin: '-72px 0px 0px', threshold: [0, .75] });
    document.querySelectorAll('main a[href="tel:+15097977999"], footer a[href="tel:+15097977999"]')
        .forEach(link => observer.observe(link));
}

const picker = document.querySelector('[data-assistance]');
if (picker) {
    const tow = picker.querySelector('[value="truck"]');
    const quote = picker.querySelector('#quote');
    const legacy = !CSS.supports('selector(:has(input))');
    function selectProblem() {
        // Older phones can still use the same native radio controls.
        if (legacy) {
            const selected = picker.querySelector('input[name="issue"]:checked');
            picker.querySelectorAll('input[name="issue"]').forEach(input => {
                picker.style.setProperty('--' + input.value, input === selected ? 'block' : 'none');
            });
            picker.style.setProperty('--is-towing', tow.checked ? '' : 'none');
            picker.style.setProperty('--is-roadside', tow.checked ? 'none' : 'inline');
            picker.dataset.ready = 'true';
        }
    }
    function restoreQuoteLink() {
        if (location.hash === '#quote' && !tow.checked) {
            tow.checked = true;
            selectProblem();
            quote.scrollIntoView({ block: 'start' });
        }
    }
    selectProblem();
    restoreQuoteLink();
    window.addEventListener('hashchange', restoreQuoteLink);
    picker.querySelector('.option-list').addEventListener('change', event => {
        selectProblem();
        if (!tow.checked && location.hash === '#quote') {
            history.replaceState(history.state, '', location.pathname + location.search);
        }
        // On a short screen the result might otherwise be entirely above the
        // user's selection. Leave keyboard focus and visible controls alone.
        const title = picker.querySelector('#home-heading');
        if (!event.target.matches(':focus-visible') && title.getBoundingClientRect().top < 40) {
            picker.scrollIntoView({ block: 'start' });
        }
    });
}

// Replay just the selected illustration's short detail on touch or keyboard.
// Reduced-motion users have no CSS animations, so there is nothing to replay.
document.querySelector('.option-list')?.addEventListener('change', event => {
    const art = event.target.closest('label')?.querySelector('.service-art');
    if (!art?.getAnimations) return;
    const effects = art.getAnimations({ subtree: true }).filter(item => item.animationName);
    const start = Math.min(...effects.map(item => item.effect.getTiming().delay));
    for (const item of effects) {
        item.effect.updateTiming({ delay: item.effect.getTiming().delay - start });
        item.currentTime = 0;
        item.play();
    }
});
