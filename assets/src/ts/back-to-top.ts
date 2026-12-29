export function initBackToTop(): void {
    const links = document.querySelectorAll<HTMLAnchorElement>(
        'a[href="#page-top"]'
    );

    if (!links.length) {
        return;
    }

    const prefersReducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    links.forEach((link) => {
        link.addEventListener('click', (event) => {
            // Preserve native browser behavior for modified clicks.
            if (
                event.defaultPrevented ||
                event.button !== 0 ||
                event.metaKey ||
                event.ctrlKey ||
                event.shiftKey ||
                event.altKey
            ) {
                return;
            }

            event.preventDefault();

            window.scrollTo({
                top: 0,
                behavior: prefersReducedMotion.matches ? 'auto' : 'smooth',
            });
        });
    });
}