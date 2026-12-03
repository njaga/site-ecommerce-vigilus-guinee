import { gsap } from 'gsap';

const intro = document.querySelector('[data-store-intro]');
const groups = document.querySelectorAll('[data-store-reveal]');
const motion = gsap.matchMedia();

motion.add('(prefers-reduced-motion: no-preference)', (context) => {
    const animateIn = (elements, distance) => gsap.from(elements, {
        y: distance,
        opacity: 0.65,
        duration: 0.42,
        stagger: 0.045,
        ease: 'power2.out',
        clearProps: 'transform,opacity',
    });

    animateIn(intro.querySelector('.storefront-hero-copy').children, 10);

    if (!('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver((entries) => {
        for (const entry of entries) {
            if (!entry.isIntersecting) continue;
            observer.unobserve(entry.target);
            context.add(() => animateIn(entry.target.children, 12));
        }
    }, { threshold: 0.12 });

    groups.forEach((group) => observer.observe(group));
    return () => observer.disconnect();
});
