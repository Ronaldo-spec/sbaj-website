/* SBAJ Farm: accessible carousel and responsive navigation. No libraries needed. */
const carousel = document.querySelector('[data-carousel]');

if (carousel) {
    const slides = Array.from(carousel.querySelectorAll('[data-slide]'));
    const dots = Array.from(carousel.querySelectorAll('[data-slide-to]'));
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const INTERVAL_MS = 4000;
    let activeIndex = 0;
    let intervalId = null;
    let carouselVisible = true;
    let touchStart = null;

    /* Photos after the first slide are fetched only once the page has loaded,
       so the first photo does not share the connection with them. */
    const loadSlideImage = (slide) => {
        const img = slide.querySelector('img[data-src]');
        if (!img) return;
        slide.style.setProperty('--hero-image', `url('${img.dataset.src}')`);
        img.src = img.dataset.src;
        img.removeAttribute('data-src');
    };

    const showSlide = (nextIndex) => {
        if (!slides.length) return;
        const index = ((nextIndex % slides.length) + slides.length) % slides.length;
        if (index === activeIndex) return;
        loadSlideImage(slides[index]);
        activeIndex = index;

        slides.forEach((slide, i) => {
            const isActive = i === activeIndex;
            slide.classList.toggle('is-active', isActive);
            slide.setAttribute('aria-hidden', String(!isActive));
        });

        dots.forEach((dot, i) => {
            const isActive = i === activeIndex;
            dot.classList.toggle('is-active', isActive);
            if (isActive) dot.setAttribute('aria-current', 'true');
            else dot.removeAttribute('aria-current');
        });
    };

    if (document.readyState === 'complete') slides.forEach(loadSlideImage);
    else window.addEventListener('load', () => slides.forEach(loadSlideImage), { once: true });

    const stopAutoSlide = () => {
        if (intervalId !== null) window.clearInterval(intervalId);
        intervalId = null;
    };

    const startAutoSlide = () => {
        stopAutoSlide();
        if (
            slides.length < 2 ||
            reducedMotion.matches ||
            document.hidden ||
            !carouselVisible ||
            /* Pause only while a keyboard user is inside the slideshow, not after a mouse click on a dot. */
            (carousel.contains(document.activeElement) && document.activeElement.matches(':focus-visible'))
        )
            return;
        intervalId = window.setInterval(() => showSlide(activeIndex + 1), INTERVAL_MS);
    };

    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            showSlide(Number(dot.dataset.slideTo));
            startAutoSlide();
        });
    });

    /* A horizontal swipe changes slides; a vertical gesture still scrolls the page. */
    carousel.addEventListener(
        'touchstart',
        (event) => {
            if (event.touches.length !== 1) return;
            touchStart = { x: event.touches[0].clientX, y: event.touches[0].clientY };
        },
        { passive: true },
    );

    carousel.addEventListener(
        'touchend',
        (event) => {
            if (!touchStart || !event.changedTouches.length) return;
            const dx = event.changedTouches[0].clientX - touchStart.x;
            const dy = event.changedTouches[0].clientY - touchStart.y;
            touchStart = null;
            if (Math.abs(dx) < 55 || Math.abs(dx) < Math.abs(dy) * 1.25) return;
            showSlide(activeIndex + (dx < 0 ? 1 : -1));
            startAutoSlide();
        },
        { passive: true },
    );

    carousel.addEventListener('touchcancel', () => {
        touchStart = null;
    });
    carousel.addEventListener('focusin', stopAutoSlide);
    carousel.addEventListener('focusout', () => window.requestAnimationFrame(startAutoSlide));
    document.addEventListener('visibilitychange', startAutoSlide);
    reducedMotion.addEventListener('change', startAutoSlide);

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            ([entry]) => {
                carouselVisible = entry.isIntersecting;
                startAutoSlide();
            },
            { threshold: 0.1 },
        );
        observer.observe(carousel);
    }
    startAutoSlide();
}

/* The mobile navigation covers the viewport without extending past small screens. */
const header = document.getElementById('site-header');
const toggle = document.getElementById('menu-toggle');
const mobileNav = document.getElementById('mobile-nav');
const compactNavigation = window.matchMedia('(max-width: 1120px)');

// Sections marked data-header-tone="deep" share the header's colour; while one sits
// under the header's lower edge (where the waves are), the header switches tone.
const toneSections = Array.from(document.querySelectorAll('[data-header-tone]'));
let headerFrame = null;

const syncHeader = () => {
    headerFrame = null;
    if (!header) return;
    header.classList.toggle('is-scrolled', window.scrollY > 30);

    const waveLine = header.getBoundingClientRect().bottom + 16;
    const toneSection = toneSections.find((section) => {
        const rect = section.getBoundingClientRect();
        return rect.top <= waveLine && rect.bottom > waveLine;
    });
    const tone = toneSection?.dataset.headerTone;
    if (tone) header.dataset.tone = tone;
    else delete header.dataset.tone;
};
const requestHeaderSync = () => {
    if (headerFrame === null) headerFrame = window.requestAnimationFrame(syncHeader);
};
window.addEventListener('scroll', requestHeaderSync, { passive: true });
window.addEventListener('resize', requestHeaderSync);
syncHeader();

if (toggle && mobileNav && header) {
    const closeMenu = (restoreFocus = false) => {
        if (mobileNav.hidden) return;
        mobileNav.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Buka menu');
        header.classList.remove('is-menu-open');
        document.body.classList.remove('menu-open');
        if (restoreFocus) toggle.focus();
    };

    const openMenu = () => {
        mobileNav.hidden = false;
        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Tutup menu');
        header.classList.add('is-menu-open');
        document.body.classList.add('menu-open');
    };

    toggle.addEventListener('click', () => {
        if (mobileNav.hidden) openMenu();
        else closeMenu();
    });

    mobileNav.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => closeMenu());
    });

    document.addEventListener('pointerdown', (event) => {
        if (!header.contains(event.target)) closeMenu();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeMenu(true);
    });

    compactNavigation.addEventListener('change', closeMenu);
}

/* Desktop navigation: one gold line glides to the hovered/focused item and returns
   to the active section's item. Without JavaScript a static underline is shown instead. */
const desktopNav = document.querySelector('.desktop-nav');
const navInk = desktopNav?.querySelector('.nav-ink');

const moveInk = (link) => {
    // offsetWidth is 0 while the desktop nav is hidden on compact screens.
    if (!navInk || !link || !link.offsetWidth) return;
    const width = Math.min(26, link.offsetWidth * 0.4);
    navInk.style.width = `${width}px`;
    navInk.style.transform = `translateX(${link.offsetLeft + (link.offsetWidth - width) / 2}px)`;
};

const activeDesktopLink = () => desktopNav?.querySelector('a.is-active') ?? desktopNav?.querySelector('a');

const restInk = () => {
    if (!desktopNav || desktopNav.matches(':hover') || desktopNav.contains(document.activeElement)) return;
    moveInk(activeDesktopLink());
};

// Jump into place without animating, e.g. on first paint or after the layout changes.
const placeInk = () => {
    if (!navInk) return;
    navInk.style.transition = 'none';
    moveInk(activeDesktopLink());
    void navInk.offsetWidth;
    navInk.style.transition = '';
};

if (desktopNav && navInk) {
    desktopNav.querySelectorAll('a').forEach((link) => {
        link.addEventListener('mouseenter', () => moveInk(link));
        link.addEventListener('focus', () => moveInk(link));
    });
    desktopNav.addEventListener('mouseleave', () => moveInk(activeDesktopLink()));
    desktopNav.addEventListener('focusout', () => window.setTimeout(restInk, 0));
    window.addEventListener('resize', placeInk);
    compactNavigation.addEventListener('change', () => window.requestAnimationFrame(placeInk));
    document.fonts?.ready.then(placeInk);
    placeInk();
    desktopNav.classList.add('has-ink');
}

/* Highlight the navigation item for the section currently below the fixed header. */
const navigationLinks = Array.from(document.querySelectorAll('.desktop-nav a[href^="#"], .mobile-nav a[href^="#"]'));
const navigationSections = [...new Set(navigationLinks.map((link) => link.getAttribute('href').slice(1)))]
    .map((id) => document.getElementById(id))
    .filter(Boolean);

let lastActiveId = null;
// A section picked from a link stays highlighted until the visitor scrolls on their own. Without this,
// a short section near the end (e.g. Informasi on a tall tablet) would show the last item instead,
// because the page cannot scroll far enough to bring it under the marker.
let pinnedSection = null;

const syncActiveNavigation = () => {
    if (!navigationSections.length) return;

    const headerHeight = header?.getBoundingClientRect().height ?? 0;
    // Switch once a section's top reaches the upper third of the visible area, not only when it hits the header.
    const marker = headerHeight + (window.innerHeight - headerHeight) * 0.35;
    let activeSection = navigationSections[0];

    for (const section of navigationSections) {
        if (section.getBoundingClientRect().top <= marker) activeSection = section;
        else break;
    }

    // At the very bottom, the final section can be shorter than the viewport.
    if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2) {
        activeSection = navigationSections[navigationSections.length - 1];
    }

    if (pinnedSection) activeSection = pinnedSection;

    if (activeSection.id === lastActiveId) return;
    lastActiveId = activeSection.id;

    navigationLinks.forEach((link) => {
        const active = link.getAttribute('href') === `#${activeSection.id}`;
        link.classList.toggle('is-active', active);
        if (active) link.setAttribute('aria-current', 'location');
        else link.removeAttribute('aria-current');
    });
    restInk();
};

if (navigationSections.length) {
    if ('IntersectionObserver' in window) {
        const sectionObserver = new IntersectionObserver(syncActiveNavigation, {
            rootMargin: '-15% 0px -65% 0px',
            threshold: 0,
        });
        navigationSections.forEach((section) => sectionObserver.observe(section));
    }

    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[href^="#"]');
        const section = link && navigationSections.find((item) => `#${item.id}` === link.getAttribute('href'));
        if (!section) return;
        pinnedSection = section;
        syncActiveNavigation();
    });

    // Any scrolling the visitor does themselves releases the pin.
    const releasePin = () => {
        if (!pinnedSection) return;
        pinnedSection = null;
        syncActiveNavigation();
    };
    ['wheel', 'touchstart', 'keydown', 'mousedown'].forEach((type) =>
        window.addEventListener(type, releasePin, { passive: true }),
    );

    window.addEventListener('scroll', syncActiveNavigation, { passive: true });
    window.addEventListener('resize', syncActiveNavigation);
    window.addEventListener('hashchange', syncActiveNavigation);
    syncActiveNavigation();
}

/* Seamless gallery loop: cloned edge slides make the wrap visually continuous. */
const gallery = document.querySelector('[data-gallery-carousel]');
if (gallery) {
    const viewport = gallery.querySelector('[data-gallery-viewport]');
    const originals = Array.from(viewport.querySelectorAll('figure'));
    const pagination = gallery.querySelector('[data-gallery-pagination]');
    const previous = gallery.querySelector('[data-gallery-prev]');
    const next = gallery.querySelector('[data-gallery-next]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const INTERVAL_MS = 4500;
    const count = originals.length;
    let position = count;
    let timer = null;
    let settleTimer = null;
    let visible = false;
    let dragging = false;
    let keyboardInteracting = false;
    let repositioning = false;

    const clone = (item) => {
        const copy = item.cloneNode(true);
        copy.removeAttribute('id');
        copy.classList.remove('reveal-item', 'is-visible');
        copy.setAttribute('aria-hidden', 'true');
        copy.setAttribute('inert', '');
        return copy;
    };
    if (count > 1) {
        originals.forEach((item) => viewport.insertBefore(clone(item), originals[0]));
        originals.forEach((item) => viewport.appendChild(clone(item)));
    }
    const slides = Array.from(viewport.querySelectorAll('figure'));
    const logicalIndex = () => (count ? ((position % count) + count) % count : 0);
    const visibleCount = () => {
        if (!slides.length) return 0;
        const gap = parseFloat(getComputedStyle(viewport).columnGap) || 0;
        const width = slides[0].getBoundingClientRect().width;
        return width > 0 ? Math.max(1, Math.round((viewport.clientWidth + gap) / (width + gap))) : 1;
    };
    const enabled = () => count > visibleCount();
    const slideLeft = (i) =>
        slides[i].getBoundingClientRect().left - viewport.getBoundingClientRect().left + viewport.scrollLeft;
    const stop = () => {
        if (timer !== null) clearInterval(timer);
        timer = null;
    };
    const updateDots = () => {
        pagination.querySelectorAll('button').forEach((dot, i) => {
            const active = i === logicalIndex();
            dot.classList.toggle('is-active', active);
            if (active) dot.setAttribute('aria-current', 'true');
            else dot.removeAttribute('aria-current');
        });
    };
    const teleport = (target) => {
        repositioning = true;
        viewport.classList.add('is-repositioning');
        position = target;
        viewport.scrollTo({ left: slideLeft(position), behavior: 'instant' });
        updateDots();
        requestAnimationFrame(() => {
            viewport.classList.remove('is-repositioning');
            repositioning = false;
        });
    };
    const settle = () => {
        clearTimeout(settleTimer);
        if (!enabled() || repositioning) return;
        // The clones are visually identical to the originals at the same logical position.
        if (position >= count * 2) teleport(position - count);
        else if (position < count) teleport(position + count);
    };
    const goTo = (target) => {
        if (!enabled()) return;
        clearTimeout(settleTimer);
        position = target;
        viewport.scrollTo({
            left: slideLeft(position),
            behavior: reducedMotion.matches ? 'instant' : 'smooth',
        });
        updateDots();
        if (reducedMotion.matches) settle();
        else settleTimer = setTimeout(settle, 850);
    };
    const start = () => {
        stop();
        if (!enabled() || !visible || document.hidden || reducedMotion.matches || dragging || keyboardInteracting)
            return;
        timer = setInterval(() => goTo(position + 1), INTERVAL_MS);
    };
    const refresh = () => {
        const active = enabled();
        previous.hidden = !active;
        next.hidden = !active;
        pagination.replaceChildren();
        if (active) {
            for (let i = 0; i < count; i++) {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'gallery-dot';
                dot.setAttribute('aria-label', `Tampilkan foto galeri ${i + 1}`);
                dot.addEventListener('click', () => {
                    goTo(count + i);
                    start();
                });
                pagination.appendChild(dot);
            }
        }
        teleport(count + logicalIndex());
        start();
    };

    previous.addEventListener('click', () => {
        goTo(position - 1);
        start();
    });
    next.addEventListener('click', () => {
        goTo(position + 1);
        start();
    });
    viewport.addEventListener(
        'scroll',
        () => {
            if (repositioning || !enabled()) return;
            const gap = parseFloat(getComputedStyle(viewport).columnGap) || 0;
            const step = slides[0].getBoundingClientRect().width + gap;
            if (step > 0) {
                position = Math.max(0, Math.min(slides.length - 1, Math.round(viewport.scrollLeft / step)));
                updateDots();
            }
            clearTimeout(settleTimer);
            settleTimer = setTimeout(settle, 200);
        },
        { passive: true },
    );

    viewport.addEventListener('pointerdown', () => {
        dragging = true;
        stop();
    });
    window.addEventListener('pointerup', () => {
        dragging = false;
        start();
    });
    window.addEventListener('pointercancel', () => {
        dragging = false;
        start();
    });
    gallery.addEventListener('keydown', () => {
        keyboardInteracting = true;
        stop();
    });
    gallery.addEventListener('focusout', () =>
        requestAnimationFrame(() => {
            if (!gallery.contains(document.activeElement)) {
                keyboardInteracting = false;
                start();
            }
        }),
    );
    document.addEventListener('visibilitychange', start);
    reducedMotion.addEventListener('change', refresh);
    window.addEventListener('resize', refresh);
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            ([entry]) => {
                visible = entry.isIntersecting;
                start();
            },
            { threshold: 0.1 },
        );
        observer.observe(gallery);
    } else visible = true;
    refresh();
}

/* Reveal only when supported; without JS all content remains visible. */
if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const items = Array.from(document.querySelectorAll('.reveal-item'));
    // Siblings (e.g. product cards) appear one after another instead of all at once.
    items.forEach((item) => {
        const siblings = Array.from(item.parentElement?.children ?? []).filter((el) =>
            el.classList.contains('reveal-item'),
        );
        const index = siblings.indexOf(item);
        if (index > 0) item.style.setProperty('--reveal-delay', `${Math.min(index, 4) * 90}ms`);
    });
    const observer = new IntersectionObserver(
        (entries, currentObserver) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                currentObserver.unobserve(entry.target);
            });
        },
        { threshold: 0.08 },
    );
    items.forEach((item) => observer.observe(item));
    document.documentElement.classList.add('js-reveal-ready');
}

/* WhatsApp invite bubble: appears once the visitor has scrolled past the hero and
   stopped scrolling, and hides again while scrolling. Closing it lasts for the current
   page view only, so a refresh brings it back. */
const invite = document.getElementById('wa-invite');
if (invite) {
    const closeButton = document.getElementById('wa-invite-close');
    const hero = document.querySelector('.hero');
    let dismissed = false;
    let idleTimer = null;

    // Over the hero the bubble would cover the slide dots and the scroll hint.
    const pastHero = () => window.scrollY > (hero?.offsetHeight ?? 0) * 0.6;

    const show = () => {
        if (!dismissed && pastHero()) invite.classList.add('is-visible');
    };
    const hide = () => invite.classList.remove('is-visible');
    const showAfter = (delay) => {
        window.clearTimeout(idleTimer);
        idleTimer = window.setTimeout(show, delay);
    };

    invite.hidden = false;
    window.addEventListener(
        'scroll',
        () => {
            if (dismissed) return;
            hide();
            showAfter(800);
        },
        { passive: true },
    );
    showAfter(1200);

    closeButton?.addEventListener('click', () => {
        dismissed = true;
        window.clearTimeout(idleTimer);
        // Keep keyboard users oriented: move focus to the WhatsApp button before hiding.
        if (invite.contains(document.activeElement)) document.querySelector('a.whatsapp-fab')?.focus();
        hide();
    });
}

/* Ask before leaving for WhatsApp. "Ya" is a real link that opens the chat in a new tab;
   "Tidak", Esc or a click outside closes the pop-up and the visitor stays on the page.
   Without JavaScript or <dialog> support, WhatsApp links simply open as before. */
const waDialog = document.getElementById('wa-confirm');
if (waDialog && typeof waDialog.showModal === 'function') {
    const confirmLink = waDialog.querySelector('[data-wa-confirm-yes]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let closeTimer = null;

    const finishClose = () => {
        window.clearTimeout(closeTimer);
        waDialog.classList.remove('is-closing');
        if (waDialog.open) waDialog.close();
    };

    const closeDialog = () => {
        if (!waDialog.open || waDialog.classList.contains('is-closing')) return;
        if (reducedMotion.matches) {
            finishClose();
            return;
        }
        waDialog.classList.add('is-closing');
        closeTimer = window.setTimeout(finishClose, 200);
    };

    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[data-wa-link]');
        // Ctrl/Cmd/Shift-click already says "open elsewhere", so let the browser handle it.
        if (!link || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        finishClose();
        confirmLink.href = link.href;
        waDialog.showModal();
    });

    // The link opens WhatsApp in a new tab by itself; only the pop-up needs closing.
    confirmLink.addEventListener('click', closeDialog);
    waDialog.querySelector('[data-wa-confirm-no]')?.addEventListener('click', closeDialog);
    waDialog.addEventListener('cancel', (event) => {
        event.preventDefault();
        closeDialog();
    });
    // A click on the dimmed backdrop lands on the <dialog> element itself.
    waDialog.addEventListener('click', (event) => {
        if (event.target === waDialog) closeDialog();
    });
}
