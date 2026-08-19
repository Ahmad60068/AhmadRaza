document.addEventListener('DOMContentLoaded', () => {
    if (window.gsap && window.ScrollTrigger) {
        gsap.registerPlugin(ScrollTrigger);
        gsap.from('[data-reveal]', { opacity: 0, y: 16, duration: 0.6, stagger: 0.08, ease: 'power2.out' });
    }
});
