document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('[data-menu-toggle]');
    const menu = document.querySelector('[data-mobile-menu]');

    if (toggle && menu) {
        toggle.addEventListener('click', () => {
            const open = menu.classList.toggle('hidden') === false;
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });

        menu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                menu.classList.add('hidden');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    const header = document.querySelector('[data-site-header]');
    if (header) {
        const onScroll = () => {
            header.classList.toggle('shadow-sm', window.scrollY > 8);
            header.classList.toggle('bg-white/95', window.scrollY > 8);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const revealItems = document.querySelectorAll('.reveal');

    if (reduceMotion || !('IntersectionObserver' in window)) {
        revealItems.forEach((el) => el.classList.add('is-visible'));
    } else {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12 },
        );

        revealItems.forEach((el) => observer.observe(el));
    }

    const countdown = document.querySelector('[data-countdown]');
    if (countdown) {
        const target = new Date(countdown.dataset.countdown);

        const tick = () => {
            const diff = target.getTime() - Date.now();
            if (Number.isNaN(target.getTime()) || diff <= 0) {
                countdown.querySelectorAll('[data-unit]').forEach((el) => (el.textContent = '০০'));
                return;
            }

            const days = Math.floor(diff / 86400000);
            const hours = Math.floor((diff % 86400000) / 3600000);
            const minutes = Math.floor((diff % 3600000) / 60000);
            const seconds = Math.floor((diff % 60000) / 1000);

            const pad = (n) => String(n).padStart(2, '0');
            const toBn = (s) => s.replace(/\d/g, (d) => '০১২৩৪৫৬৭৮৯'[Number(d)]);

            countdown.querySelector('[data-unit="days"]').textContent = toBn(pad(days));
            countdown.querySelector('[data-unit="hours"]').textContent = toBn(pad(hours));
            countdown.querySelector('[data-unit="minutes"]').textContent = toBn(pad(minutes));
            countdown.querySelector('[data-unit="seconds"]').textContent = toBn(pad(seconds));
        };

        tick();
        window.setInterval(tick, 1000);
    }

    const lightboxLinks = Array.from(document.querySelectorAll('[data-lightbox]'));
    const lightbox = document.querySelector('[data-lightbox-modal]');

    if (lightbox && lightboxLinks.length) {
        const imgEl = lightbox.querySelector('[data-lightbox-img]');
        const capEl = lightbox.querySelector('[data-lightbox-caption]');
        let lightboxIndex = 0;

        const render = (i) => {
            lightboxIndex = (i + lightboxLinks.length) % lightboxLinks.length;
            const link = lightboxLinks[lightboxIndex];
            const inner = link.querySelector('img');
            const alt = inner ? inner.getAttribute('alt') : '';
            imgEl.src = link.getAttribute('href');
            imgEl.alt = alt || '';
            capEl.textContent = alt || '';
        };

        const openLightbox = (i) => {
            render(i);
            lightbox.classList.remove('hidden');
            lightbox.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        };

        const closeLightbox = () => {
            lightbox.classList.add('hidden');
            lightbox.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        };

        lightboxLinks.forEach((link, i) => {
            link.addEventListener('click', (event) => {
                event.preventDefault();
                openLightbox(i);
            });
        });

        lightbox.querySelector('[data-lightbox-close]').addEventListener('click', closeLightbox);
        lightbox.querySelector('[data-lightbox-prev]').addEventListener('click', () => render(lightboxIndex - 1));
        lightbox.querySelector('[data-lightbox-next]').addEventListener('click', () => render(lightboxIndex + 1));
        lightbox.addEventListener('click', (event) => {
            if (event.target === lightbox) closeLightbox();
        });

        document.addEventListener('keydown', (event) => {
            if (lightbox.classList.contains('hidden')) return;
            if (event.key === 'Escape') closeLightbox();
            else if (event.key === 'ArrowLeft') render(lightboxIndex - 1);
            else if (event.key === 'ArrowRight') render(lightboxIndex + 1);
        });
    }
});