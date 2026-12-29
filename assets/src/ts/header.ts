export function initHeader(): void {
    const menuToggle = document.querySelector<HTMLButtonElement>(
        '[data-menu-toggle]'
    );

    const menuClose = document.querySelector<HTMLButtonElement>(
        '[data-menu-close]'
    );

    const mobileMenu = document.querySelector<HTMLElement>(
        '[data-mobile-menu]'
    );

    const menuOverlay = document.querySelector<HTMLButtonElement>(
        '[data-menu-overlay]'
    );

    const searchToggle = document.querySelector<HTMLButtonElement>(
        '[data-search-toggle]'
    );

    const searchPanel = document.querySelector<HTMLElement>(
        '[data-search-panel]'
    );

    const searchInput = document.querySelector<HTMLInputElement>(
        '[data-search-input]'
    );

    if (!menuToggle || !mobileMenu || !menuOverlay) {
        return;
    }

    let menuIsOpen = false;
    let previousBodyOverflow = '';

    const focusableSelector = [
        'a[href]',
        'button:not([disabled])',
        'input:not([disabled])',
        '[tabindex]:not([tabindex="-1"])',
    ].join(',');


    // Search Panel

    function setSearchOpen(open: boolean): void {
        if (!searchToggle || !searchPanel) {
            return;
        }

        searchPanel.hidden = !open;

        searchToggle.setAttribute(
            'aria-expanded',
            String(open)
        );

        if (open) {
            closeMenu(false);

            searchInput?.focus();
        }
    }


    function closeSearch(restoreFocus = false): void {
        if (!searchToggle || !searchPanel) {
            return;
        }

        if (searchPanel.hidden) {
            return;
        }

        setSearchOpen(false);

        if (restoreFocus) {
            searchToggle.focus();
        }
    }


    searchToggle?.addEventListener('click', () => {
        if (!searchPanel) {
            return;
        }

        setSearchOpen(searchPanel.hidden);
    });


    // Mobile Navigation

    function setMenuOpen(
        open: boolean,
        restoreFocus = false
    ): void {

        if (menuIsOpen === open) {
            return;
        }

        menuIsOpen = open;

        mobileMenu.classList.toggle(
            'translate-x-full',
            !open
        );

        mobileMenu.classList.toggle(
            'translate-x-0',
            open
        );

        mobileMenu.setAttribute(
            'aria-hidden',
            String(!open)
        );

        mobileMenu.inert = !open;

        menuOverlay.classList.toggle(
            'opacity-0',
            !open
        );

        menuOverlay.classList.toggle(
            'opacity-100',
            open
        );

        menuOverlay.classList.toggle(
            'pointer-events-none',
            !open
        );

        menuOverlay.setAttribute(
            'aria-hidden',
            String(!open)
        );

        menuOverlay.inert = !open;

        menuToggle.setAttribute(
            'aria-expanded',
            String(open)
        );

        menuToggle.setAttribute(
            'aria-label',
            open ? 'بستن منو' : 'باز کردن منو'
        );

        if (open) {
            closeSearch();

            previousBodyOverflow = document.body.style.overflow;

            document.body.style.overflow = 'hidden';

            requestAnimationFrame(() => {
                menuClose?.focus();
            });

        } else {

            document.body.style.overflow = previousBodyOverflow;

            if (restoreFocus) {
                menuToggle.focus();
            }
        }
    }


    function closeMenu(restoreFocus = false): void {
        setMenuOpen(false, restoreFocus);
    }


    menuToggle.addEventListener('click', () => {
        setMenuOpen(!menuIsOpen);
    });

    menuClose?.addEventListener('click', () => {
        closeMenu(true);
    });

    menuOverlay.addEventListener('click', () => {
        closeMenu(true);
    });


    // Close menu after navigation

    mobileMenu.addEventListener('click', (event: MouseEvent) => {
        const target = event.target;

        if (
            target instanceof Element &&
            target.closest('a[href]')
        ) {
            closeMenu();
        }
    });


    // Keyboard accessibility

    document.addEventListener('keydown', (event: KeyboardEvent) => {

        if (event.key === 'Escape') {

            if (menuIsOpen) {
                closeMenu(true);
                return;
            }

            closeSearch(true);
        }


        if (event.key !== 'Tab' || !menuIsOpen) {
            return;
        }

        const focusableElements = Array.from(
            mobileMenu.querySelectorAll<HTMLElement>(
                focusableSelector
            )
        ).filter((element) => {
            return !element.hasAttribute('hidden');
        });

        if (focusableElements.length === 0) {
            event.preventDefault();
            return;
        }

        const firstElement = focusableElements[0];
        const lastElement = focusableElements[
        focusableElements.length - 1
            ];

        if (
            event.shiftKey &&
            document.activeElement === firstElement
        ) {
            event.preventDefault();
            lastElement.focus();

        } else if (
            !event.shiftKey &&
            document.activeElement === lastElement
        ) {
            event.preventDefault();
            firstElement.focus();
        }
    });


    // Close mobile UI when desktop breakpoint is reached

    window.addEventListener('resize', () => {

        if (window.innerWidth >= 1024) {
            closeMenu();
        }

        if (window.innerWidth >= 1280) {
            closeSearch();
        }

    });

}