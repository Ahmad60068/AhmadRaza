document.addEventListener('DOMContentLoaded', () => {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const navbar = document.querySelector('.vm-navbar');

    document.body.classList.add('is-ready');

    if (navbar) {
        const updateNavbar = () => navbar.classList.toggle('is-scrolled', window.scrollY > 24);
        updateNavbar();
        window.addEventListener('scroll', updateNavbar, { passive: true });
    }

    if (reducedMotion || !window.gsap) {
        document.querySelectorAll('[data-reveal], [data-hero-line]').forEach((element) => {
            element.style.opacity = '1';
            element.style.transform = 'none';
        });
        return;
    }

    if (window.ScrollTrigger) {
        gsap.registerPlugin(ScrollTrigger);
    }

    const heroLines = document.querySelectorAll('[data-hero-line]');
    if (heroLines.length) {
        gsap.fromTo(heroLines, { opacity: 0, y: 24 }, {
            opacity: 1,
            y: 0,
            duration: .7,
            stagger: .1,
            ease: 'power3.out',
        });
    }

    const revealElements = document.querySelectorAll('[data-reveal]');
    revealElements.forEach((element) => {
        if (window.ScrollTrigger) {
            gsap.fromTo(element, { opacity: 0, y: 22 }, {
                opacity: 1,
                y: 0,
                duration: .65,
                ease: 'power2.out',
                scrollTrigger: { trigger: element, start: 'top 88%', once: true },
            });
        } else {
            gsap.fromTo(element, { opacity: 0, y: 18 }, { opacity: 1, y: 0, duration: .6, ease: 'power2.out' });
        }
    });

    document.querySelectorAll('[data-counter]').forEach((counter) => {
        const target = Number(counter.dataset.counter || 0);
        const state = { value: 0 };
        gsap.to(state, {
            value: target,
            duration: 1.2,
            ease: 'power2.out',
            scrollTrigger: window.ScrollTrigger ? { trigger: counter, start: 'top 90%', once: true } : undefined,
            onUpdate: () => { counter.textContent = Math.round(state.value); },
        });
    });
});
