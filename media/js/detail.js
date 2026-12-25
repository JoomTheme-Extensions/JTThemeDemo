/** Copyright (C) 2026 JoomTheme. License: GPL-2.0-or-later. */
const detail = document.querySelector('[data-jt-detail]');
if (detail) {
    const image = detail.querySelector('[data-jt-main-image]');
    const caption = detail.querySelector('[data-jt-main-caption]');
    const thumbnails = detail.querySelectorAll('[data-jt-gallery-image]');
    thumbnails.forEach((thumbnail) => {
        thumbnail.setAttribute('aria-label', thumbnail.dataset.inlineLabel);
        thumbnail.addEventListener('click', (event) => {
            if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            image.src = thumbnail.href;
            image.alt = thumbnail.dataset.alt;
            caption.textContent = thumbnail.dataset.caption;
            caption.hidden = !thumbnail.dataset.caption;
            thumbnails.forEach((candidate) => {
                if (candidate === thumbnail) candidate.setAttribute('aria-current', 'true');
                else candidate.removeAttribute('aria-current');
            });
        });
    });
}
