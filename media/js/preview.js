/** Copyright (C) 2026 JoomTheme. License: GPL-2.0-or-later. */
const preview = document.querySelector('[data-jt-preview]');

if (preview) {
    const stage = preview.querySelector('[data-jt-stage]');
    const deviceControls = preview.querySelector('[data-jt-devices]');
    const mobileDeviceControls = preview.querySelector('[data-jt-mobile-devices]');
    const mobileMenu = preview.querySelector('[data-jt-mobile-menu]');
    const frame = preview.querySelector('#jt-demo-frame');
    const imageWrap = preview.querySelector('[data-jt-image-wrap]');
    const switchControls = preview.querySelector('[data-jt-view-switch]');
    const screenshotButtons = [...preview.querySelectorAll('[data-jt-show-screenshot]')];
    const liveButtons = [...preview.querySelectorAll('[data-jt-show-live]')];
    const screenshot = preview.querySelector('[data-jt-preview-image]');
    const imageError = preview.querySelector('[data-jt-image-error]');

    const show = preview.querySelector('[data-jt-show]');
    const hideButtons = [...preview.querySelectorAll('[data-jt-hide]')];
    const fullButtons = [...preview.querySelectorAll('[data-jt-full]')];
    const rotateButtons = [...preview.querySelectorAll('[data-jt-rotate]')];
    const closeMenu = () => {
        if (mobileMenu?.open) {
            mobileMenu.open = false;
            mobileMenu.querySelector('summary')?.focus({ preventScroll: true });
        }
    };
    const clean = (hidden) => {
        closeMenu();
        preview.dataset.clean = String(hidden);
        show.hidden = !hidden;
        const target = hidden ? show : hideButtons.find(b => b.getClientRects().length) || mobileMenu?.querySelector('summary');
        target?.focus({ preventScroll: true });
    };
    if (show) {
        show.addEventListener('click', () => clean(false));
        hideButtons.forEach(button => {
            button.hidden = false;
            button.addEventListener('click', () => clean(true));
        });
    }
    if (document.fullscreenEnabled && preview.requestFullscreen) {
        const syncFull = () => fullButtons.forEach(button =>
            button.setAttribute('aria-pressed', String(document.fullscreenElement === preview)));
        document.addEventListener('fullscreenchange', syncFull);
        syncFull();
        fullButtons.forEach(button => {
            button.hidden = false;
            button.addEventListener('click', async () => {
                closeMenu();
                try {
                    if (document.fullscreenElement === preview) await document.exitFullscreen();
                    else await preview.requestFullscreen();
                } catch {
                    // Browser permissions can deny fullscreen even on supported devices.
                    clean(true);
                }
            });
        });
    }

    // Width controls apply only to live iframes, not static screenshots.
    if (stage && frame && deviceControls) {
        deviceControls.hidden = false;
        if (mobileDeviceControls) mobileDeviceControls.hidden = false;
        const buttons = [...preview.querySelectorAll('[data-jt-device]')];
        const key = 'com_jtdemomanager.device';
        const orientation = (landscape) => {
            stage.dataset.landscape = String(landscape);
            rotateButtons.forEach(button => {
                button.hidden = stage.dataset.device === 'desktop';
                button.setAttribute('aria-pressed', String(landscape));
            });
        };
        orientation(false);
        rotateButtons.forEach(button => button.addEventListener('click', () => {
            orientation(stage.dataset.landscape !== 'true');
            closeMenu();
        }));
        const selectDevice = (device) => {
            if (!buttons.some((button) => button.dataset.jtDevice === device)) return;
            const changed = stage.dataset.device !== device;
            stage.dataset.device = device;
            if (changed) orientation(false);
            buttons.forEach((item) => {
                item.setAttribute('aria-pressed', String(item.dataset.jtDevice === device));
            });
        };
        const restoreDevice = () => {
            try { selectDevice(sessionStorage.getItem(key)); } catch { /* Storage is optional. */ }
        };
        restoreDevice();
        window.addEventListener('pageshow', restoreDevice);
        buttons.forEach((button) => {
            button.addEventListener('click', () => {
                selectDevice(button.dataset.jtDevice);
                try { sessionStorage.setItem(key, button.dataset.jtDevice); } catch { /* Private browsing. */ }
                if (mobileMenu?.open) {
                    mobileMenu.open = false;
                    mobileMenu.querySelector('summary')?.focus({ preventScroll: true });
                }
            });
        });
    }

    // A failed image request should never leave a broken-image icon as the preview.
    if (screenshot && imageError) {
        const showError = () => {
            const figure = screenshot.closest('figure');
            if (figure) figure.hidden = true;
            imageError.hidden = false;
        };
        screenshot.addEventListener('error', showError);
        if (screenshot.complete && screenshot.naturalWidth === 0) showError();
    }

    // Never infer iframe failure from load: blocked X-Frame-Options/CSP can still fire load.
    // A visitor can select a local screenshot manually without weakening sandbox flags.
    if (frame && imageWrap && switchControls && screenshotButtons.length && liveButtons.length) {
        switchControls.hidden = false;
        const mobileSwitch = preview.querySelector('[data-jt-mobile-switch]');
        if (mobileSwitch) mobileSwitch.hidden = false;
        const liveUrl = frame.getAttribute('data-live-url') || frame.getAttribute('src');
        const selectView = (view) => {
            const isImage = view === 'image';
            stage.dataset.view = view;
            // Hiding an iframe does not stop its scripts, cookie exceptions or
            // network requests. Unload it while displaying the screenshot.
            // Restoring the original URL starts a fresh sandboxed navigation.
            if (isImage) {
                frame.setAttribute('src', 'about:blank');
                frame.hidden = true;
            } else {
                frame.hidden = false;
                frame.setAttribute('src', liveUrl);
            }
            imageWrap.hidden = !isImage;
            screenshotButtons.forEach((button) => {
                button.hidden = isImage;
                button.setAttribute('aria-pressed', String(isImage));
            });
            liveButtons.forEach((button) => {
                button.hidden = !isImage;
                button.setAttribute('aria-pressed', String(!isImage));
            });
            if (deviceControls) deviceControls.hidden = isImage;
            if (mobileDeviceControls) mobileDeviceControls.hidden = isImage;
        };
        if (frame.getAttribute('data-live-url')) selectView('image');
        const changeView = (view) => {
            selectView(view);
            const replacement = (view === 'image' ? liveButtons : screenshotButtons)
                .find((button) => button.getClientRects().length > 0);
            replacement?.focus({ preventScroll: true });
            if (mobileMenu?.open) {
                mobileMenu.open = false;
                mobileMenu.querySelector('summary')?.focus({ preventScroll: true });
            }
        };
        screenshotButtons.forEach((button) => button.addEventListener('click', () => changeView('image')));
        liveButtons.forEach((button) => button.addEventListener('click', () => changeView('live')));
    }

    // Close the native mobile menu on an outside click, without changing page navigation.
    if (mobileMenu) {
        // Cross-origin iframes swallow parent pointer events; the menu backdrop
        // handles outside taps even when the preview contains an iframe.
        mobileMenu.querySelector('[data-jt-mobile-backdrop]')?.addEventListener('click', () => {
            mobileMenu.open = false;
        });
        document.addEventListener('click', (event) => {
            if (mobileMenu.open && !mobileMenu.contains(event.target)) mobileMenu.open = false;
        });
    }

    const close = preview.querySelector('[data-jt-close]');
    if (close) {
        document.addEventListener('keydown', (event) => {
            // Keyboard events inside cross-origin iframes stay in that iframe.
            if (event.key === 'Escape' && !event.defaultPrevented && !event.metaKey && !event.ctrlKey && !event.altKey) {
                if (document.fullscreenElement) return;
                if (preview.dataset.clean === 'true') {
                    clean(false);
                    return;
                }
                if (mobileMenu?.open) {
                    closeMenu();
                    return;
                }
                if (preview.querySelector('.jt-preview__help[open]')) {
                    const help = preview.querySelector('.jt-preview__help[open]');
                    help.open = false;
                    help.querySelector('summary')?.focus({ preventScroll: true });
                    return;
                }
                window.location.assign(close.href);
            }
        });
    }
}
