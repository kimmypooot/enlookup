/**
 * v-reveal: the element fades up into place the first time it scrolls into
 * view. Skipped for people who ask for reduced motion.
 */
export const vReveal = {
    mounted(el, binding) {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
            return;
        }

        const hidden = ['opacity-0', 'translate-y-5'];
        el.classList.add('transition-all', 'duration-700', 'ease-out', ...hidden);
        el.style.transitionDelay = `${binding.value ?? 0}s`;

        const observer = new IntersectionObserver(
            ([entry]) => {
                if (entry.isIntersecting) {
                    el.classList.remove(...hidden);
                    observer.disconnect();
                }
            },
            { threshold: 0.12 },
        );

        observer.observe(el);
        el._revealObserver = observer;
    },
    unmounted(el) {
        el._revealObserver?.disconnect();
    },
};