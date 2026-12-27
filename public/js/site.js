document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.nav-links');
    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const open = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    const homeSlides = document.querySelectorAll('[data-home-slide]');
    if (homeSlides.length > 1) {
        let currentSlide = 0;
        window.setInterval(() => {
            homeSlides[currentSlide].style.display = 'none';
            currentSlide = (currentSlide + 1) % homeSlides.length;
            homeSlides[currentSlide].style.display = 'grid';
        }, 6000);
    }

    const banner = document.getElementById('cookieBanner');
    const consent = localStorage.getItem('caregofirst_cookie_consent');
    if (banner && !consent) banner.classList.add('show');

    const closeBanner = () => banner?.classList.remove('show');
    document.querySelectorAll('[data-cookie]').forEach(button => {
        button.addEventListener('click', () => {
            const choice = button.dataset.cookie;
            localStorage.setItem('caregofirst_cookie_consent', choice);
            closeBanner();
        });
    });
    document.querySelector('.cookie-close')?.addEventListener('click', () => {
        localStorage.setItem('caregofirst_cookie_consent', 'closed');
        closeBanner();
    });
});
