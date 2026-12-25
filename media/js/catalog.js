/** Copyright (C) 2026 JoomTheme. License: GPL-2.0-or-later. */
const catalog = document.querySelector('[data-jt-catalog]');
if (catalog) {
    const form = catalog.querySelector('form');
    form?.querySelectorAll('[name=sort], [name=category_id]').forEach((input) => {
        input.addEventListener('change', () => form.requestSubmit());
    });
    const signature = () => {
        const url = new URL(window.location.href);
        return JSON.stringify([url.pathname, url.searchParams.get('Itemid'), url.searchParams.get('limit'), url.searchParams.get('sort') || 'latest', url.searchParams.get('category_id') || '0', url.searchParams.get('search') || '', url.searchParams.get('limitstart') || url.searchParams.get('start') || '0']);
    };
    catalog.querySelectorAll('[data-jt-preview-link], [data-jt-detail-link]').forEach((link) => {
        link.addEventListener('click', () => {
            try {
                sessionStorage.setItem('jt-catalog-position', JSON.stringify({
                    signature: signature(), scroll: window.scrollY, id: link.closest('[id]').id,
                    action: link.hasAttribute('data-jt-detail-link') ? 'details' : 'preview',
                }));
            } catch { /* Storage is optional; normal anchors still work. */ }
        });
    });
    const restore = () => {
        try {
            const position = JSON.parse(sessionStorage.getItem('jt-catalog-position'));
            if (position?.signature === signature()) {
                if (window.location.hash.startsWith('#jt-demo-') && window.location.hash !== '#' + position.id) {
                    sessionStorage.removeItem('jt-catalog-position');
                    return;
                }
                const card = document.getElementById(position.id);
                const selector = position.action === 'details' ? '[data-jt-detail-link]' : '[data-jt-preview-link]';
                card?.querySelector(`.jt-catalog__actions ${selector}`)?.focus({ preventScroll: true });
                window.scrollTo(0, position.scroll);
                sessionStorage.removeItem('jt-catalog-position');
            }
        } catch { /* A missing or invalid saved position must not block the catalog. */ }
    };
    if (document.readyState === 'complete') restore();
    else window.addEventListener('load', restore, { once: true });
    window.addEventListener('pageshow', (event) => { if (event.persisted) restore(); });
}
