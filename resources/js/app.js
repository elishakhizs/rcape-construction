
document.addEventListener('DOMContentLoaded', () => {

    // =====================================
    // SCROLL REVEAL ANIMATIONS
    // =====================================

    const revealElements = document.querySelectorAll('[data-reveal]');

    const revealObserver = new IntersectionObserver((entries, observer) => {

        entries.forEach((entry) => {

            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }

        });

    }, {
        threshold: 0.12
    });

    revealElements.forEach((element) => {
        revealObserver.observe(element);
    });


    // =====================================
    // MOBILE NAVIGATION
    // =====================================

    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');

    if (menuToggle && navLinks) {

        menuToggle.addEventListener('click', () => {

            const isOpen = navLinks.classList.toggle('open');

            menuToggle.setAttribute('aria-expanded', isOpen);

        });

        navLinks.querySelectorAll('a').forEach((link) => {

            link.addEventListener('click', () => {

                navLinks.classList.remove('open');
                menuToggle.setAttribute('aria-expanded', 'false');

            });

        });

    }

});
