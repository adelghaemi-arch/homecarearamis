(() => {
    'use strict';
    const badges = [...document.querySelectorAll('[data-aramis-review-expires]')];
    if (!badges.length) return;
    let timer;
    function refresh() {
        clearTimeout(timer);
        const now = Date.now();
        let next = Infinity;
        for (const badge of badges) {
            const expires = Number(badge.dataset.aramisReviewExpires) * 1000;
            const remaining = expires - now;
            const active = Number.isFinite(expires) && remaining > 0;
            if (!active) {
                const popover = badge.querySelector('[popover]');
                if (!badge.hidden && popover && typeof popover.hidePopover === 'function' && popover.matches(':popover-open')) popover.hidePopover();
                const row = badge.closest('.has-aramis-approval');
                if (row) row.classList.remove('has-aramis-approval');
            }
            badge.hidden = !active;
            if (active) next = Math.min(next, remaining);
        }
        if (Number.isFinite(next)) timer = setTimeout(refresh, Math.min(next + 50, 2147483647));
    }
    document.addEventListener('visibilitychange', refresh);
    window.addEventListener('pageshow', refresh);
    refresh();
})();
