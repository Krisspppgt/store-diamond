import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const revealTargets = [
        ...document.querySelectorAll('[data-reveal], main form > div, main .bg-brand-surface:not(.receipt-card), body > section a.bg-brand-surface'),
    ].filter((element, index, elements) =>
        !element.classList.contains('animate-receipt-enter') &&
        elements.indexOf(element) === index &&
        !elements.some((candidate) => candidate !== element && candidate.contains(element) && candidate.matches('main form > div, main .bg-brand-surface:not(.receipt-card)'))
    );

    if (reducedMotion || !('IntersectionObserver' in window)) {
        return;
    }

    revealTargets.forEach((element, index) => {
        element.dataset.reveal = '';
        element.style.setProperty('--reveal-delay', `${Math.min(index % 6, 5) * 55}ms`);
    });

    const observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const delay = Number.parseInt(entry.target.style.getPropertyValue('--reveal-delay'), 10) || 0;
            entry.target.animate([
                { opacity: 0, transform: 'translateY(14px) scale(.985)' },
                { opacity: 1, transform: 'translateY(0)' },
            ], {
                duration: 550,
                delay,
                easing: 'cubic-bezier(.2, .75, .25, 1)',
                fill: 'none',
            });
            currentObserver.unobserve(entry.target);
        });
    }, { threshold: 0.08 });

    revealTargets.forEach((element) => observer.observe(element));
});
