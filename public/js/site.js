document.addEventListener('DOMContentLoaded', () => {

    /* =====================================
       RESPONSIVE NAVIGATION
    ===================================== */

    const menuToggle = document.getElementById('menuToggle');
    const nav = document.getElementById('mainNavigation');

    const dropdown = document.getElementById('productsDropdown');
    const dropdownToggle = document.getElementById('productsDropdownToggle');
    const dropdownMenu = document.getElementById('productsDropdownMenu');

    const isMobile = () => window.matchMedia('(max-width: 991px)').matches;

    // Mobile menu controls
    const openMenu = () => {
        if (!nav || !menuToggle) return;

        nav.classList.add('is-open');
        menuToggle.setAttribute('aria-expanded', 'true');
        menuToggle.setAttribute('aria-label', 'Close navigation menu');
        menuToggle.innerHTML = '&times;';
    };

    const closeMenu = () => {
        if (!nav || !menuToggle) return;

        nav.classList.remove('is-open');
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.setAttribute('aria-label', 'Open navigation menu');
        menuToggle.innerHTML = '&#9776;';

        closeDropdown();
    };

    // Product dropdown controls
    const openDropdown = () => {
        if (!dropdown || !dropdownToggle || !dropdownMenu) return;

        dropdown.classList.add('is-open');
        dropdownToggle.setAttribute('aria-expanded', 'true');
        dropdownMenu.setAttribute('aria-hidden', 'false');
    };

    const closeDropdown = () => {
        if (!dropdown || !dropdownToggle || !dropdownMenu) return;

        dropdown.classList.remove('is-open');
        dropdownToggle.setAttribute('aria-expanded', 'false');
        dropdownMenu.setAttribute('aria-hidden', 'true');
    };

    const toggleDropdown = () => {
        if (!dropdown) return;

        if (dropdown.classList.contains('is-open')) {
            closeDropdown();
        } else {
            openDropdown();
        }
    };

    // Initialize menu and dropdown
    if (menuToggle && nav) {

        menuToggle.setAttribute('aria-expanded', 'false');

        menuToggle.addEventListener('click', event => {
            event.stopPropagation();

            if (nav.classList.contains('is-open')) {
                closeMenu();
            } else {
                openMenu();
            }
        });
    }

    if (dropdown && dropdownToggle && dropdownMenu) {

        closeDropdown();

        dropdownToggle.addEventListener('click', event => {
            event.preventDefault();
            event.stopPropagation();

            // Automatically open the mobile navigation if necessary
            if (isMobile() && nav && !nav.classList.contains('is-open')) {
                openMenu();
            }

            toggleDropdown();
        });
    }

    // All normal navigation and dropdown links navigate normally.
    // Close the mobile menu after a link is selected.
    if (nav) {
        nav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                closeDropdown();

                if (isMobile()) {
                    closeMenu();
                }
            });
        });
    }

    // Close dropdown and mobile navigation when clicking outside
    document.addEventListener('click', event => {

        if (dropdown && !dropdown.contains(event.target)) {
            closeDropdown();
        }

        if (
            isMobile() &&
            nav &&
            menuToggle &&
            !nav.contains(event.target) &&
            !menuToggle.contains(event.target)
        ) {
            closeMenu();
        }
    });

    // Escape key closes navigation
    document.addEventListener('keydown', event => {

        if (event.key === 'Escape') {
            closeDropdown();
            closeMenu();

            if (menuToggle) {
                menuToggle.focus();
            }
        }
    });

    // Reset mobile menu when switching to desktop
    window.addEventListener('resize', () => {

        if (!isMobile()) {
            closeMenu();
        }

    });


    /* =====================================
       HOMEPAGE SLIDER
    ===================================== */

    const homeSlides = document.querySelectorAll('[data-home-slide]');

    if (homeSlides.length > 1) {

        let currentSlide = 0;
        let slideInterval = null;

        homeSlides.forEach((slide, index) => {
            slide.style.display = index === 0 ? 'grid' : 'none';
        });

        const showNextSlide = () => {

            homeSlides[currentSlide].style.display = 'none';

            currentSlide = (currentSlide + 1) % homeSlides.length;

            homeSlides[currentSlide].style.display = 'grid';
        };

        const stopSlider = () => {
            if (slideInterval !== null) {
                window.clearInterval(slideInterval);
                slideInterval = null;
            }
        };

        const startSlider = () => {
            stopSlider();
            slideInterval = window.setInterval(showNextSlide, 6000);
        };

        startSlider();

        document.addEventListener('visibilitychange', () => {

            if (document.hidden) {
                stopSlider();
            } else {
                startSlider();
            }

        });
    }


    /* =====================================
       COOKIE CONSENT
    ===================================== */

    const banner = document.getElementById('cookieBanner');

    if (banner) {

        const consentKey = 'caregofirst_cookie_consent';

        let consent = null;

        try {
            consent = localStorage.getItem(consentKey);
        } catch (error) {
            console.warn('Cookie storage unavailable.');
        }

        if (!consent) {
            banner.classList.add('show');
        }

        const closeBanner = () => {
            banner.classList.remove('show');
        };

        const saveConsent = choice => {

            try {
                localStorage.setItem(consentKey, choice);
            } catch (error) {
                console.warn('Unable to save cookie preference.');
            }

            closeBanner();
        };

        banner.querySelectorAll('[data-cookie]').forEach(button => {

            button.addEventListener('click', () => {
                saveConsent(button.dataset.cookie);
            });

        });

        banner.querySelector('.cookie-close')?.addEventListener('click', () => {
            saveConsent('closed');
        });
    }


    /* =====================================
       ACCESSIBILITY BUTTON
    ===================================== */

    const accessibilityButton = document.querySelector('.accessibility');

    accessibilityButton?.addEventListener('click', () => {

        document.body.classList.toggle('accessibility-mode');

        const enabled = document.body.classList.contains('accessibility-mode');

        accessibilityButton.setAttribute(
            'aria-pressed',
            enabled ? 'true' : 'false'
        );

    });

});


function openProductLightbox(image) {

    const lightbox = document.getElementById('productLightbox');
    const enlargedImage = document.getElementById('productLightboxImage');

    enlargedImage.src = image.src;
    enlargedImage.alt = image.alt;

    lightbox.classList.add('active');

    document.body.style.overflow = 'hidden';
}

function closeProductLightbox(event) {

    const lightbox = document.getElementById('productLightbox');

    if (
        event.target === lightbox ||
        event.target.closest('.product-lightbox-close')
    ) {

        lightbox.classList.remove('active');

        document.body.style.overflow = '';

    }
}

document.addEventListener('keydown', function(event) {

    if (event.key === 'Escape') {

        const lightbox = document.getElementById('productLightbox');

        if (lightbox) {

            lightbox.classList.remove('active');

            document.body.style.overflow = '';

        }

    }

});
