

document.addEventListener('DOMContentLoaded', function () {
    const menuToggle = document.querySelector('.menu-toggle');
    const mobileNav = document.querySelector('.mobile-nav');


    menuToggle.addEventListener('click', async function () {
        menuToggle.classList.toggle('active');
        if (mobileNav.classList.contains('active')) {
            mobileNav.classList.toggle('active');
            setTimeout(() => {
                mobileNav.classList.toggle('display');
            }, 500);
        } else {

            mobileNav.classList.toggle('display');
            setTimeout(() => {
                mobileNav.classList.toggle('active');
            }, 100);
        }
    });





});



const servicePriceToggles = document.querySelectorAll(
    '.service-pricing__item-title-wrapper'
);

servicePriceToggles.forEach(toggle => {
    toggle.addEventListener('click', function () {

        const subList = document.getElementById(this.id + '-sub');
        if (!subList) return;

        // Check whether clicked item is already active
        const isActive = this.classList.contains('active');

        // Close all currently active items
        servicePriceToggles.forEach(item => {
            item.classList.remove('active');

            const content = document.getElementById(item.id + '-sub');

            if (content) {
                content.classList.remove('active');
            }
        });

        // Open clicked item only if it was previously closed
        if (!isActive) {
            this.classList.add('active');
            subList.classList.add('active');
        }

    });
});

const faqItemsToggle = document.querySelectorAll(
    '.faq-item__title'
);

faqItemsToggle.forEach(toggle => {
    toggle.addEventListener('click', function () {

        const subList = document.getElementById(this.id + '-content');
        if (!subList) return;

        // Check whether clicked item is already active
        const isActive = this.classList.contains('active');

        // Close all currently active items
        faqItemsToggle.forEach(item => {
            item.classList.remove('active');

            const content = document.getElementById(item.id + '-content');

            if (content) {
                content.classList.remove('active');
            }
        });

        // Open clicked item only if it was previously closed
        if (!isActive) {
            this.classList.add('active');
            subList.classList.add('active');
        }

    });
});




jQuery(function ($) {

    $('.owl-carousel').owlCarousel({
        items: 1,
        loop: true,
        margin: 0,
        nav: false,
        dots: true,

        // Fade transition
        animateOut: 'fadeOut',
        animateIn: 'fadeIn',

        // Automatic sliding
        autoplay: true,
        autoplayTimeout: 6000,
        autoplayHoverPause: false,

        // Transition speed
        smartSpeed: 3000,
        autoplaySpeed: 3000,
        dotsSpeed: 3000
    });

});

; (() => {
    const dialog = document.getElementById('hf-announcement');

    if (!dialog || typeof dialog.showModal !== 'function') {
        return;
    }

    let closeTimer;

    const finishClose = () => {
        window.clearTimeout(closeTimer);
        dialog.close();
    };

    const requestClose = () => {
        if (!dialog.open || dialog.classList.contains('is-closing')) return;

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            finishClose();
            return;
        }

        dialog.classList.add('is-closing');
        // Fallback in case an animation is interrupted or disabled.
        closeTimer = window.setTimeout(finishClose, 260);
    };

    dialog.addEventListener('animationend', (event) => {
        if (event.target === dialog && event.animationName === 'hf-announcement-exit') {
            finishClose();
        }
    });

    dialog.addEventListener('cancel', (event) => {
        event.preventDefault();
        requestClose();
    });

    dialog.querySelector('.hf-announcement__dismiss').addEventListener('submit', (event) => {
        event.preventDefault();
        requestClose();
    });

    dialog.addEventListener('close', () => {
        window.clearTimeout(closeTimer);
        dialog.classList.remove('is-closing');
        document.documentElement.classList.remove('hf-announcement-open');
    });

    dialog.addEventListener('click', (event) => {
        if (event.target !== dialog) return;

        const bounds = dialog.getBoundingClientRect();
        if (event.clientX < bounds.left || event.clientX > bounds.right ||
            event.clientY < bounds.top || event.clientY > bounds.bottom) {
            requestClose();
        }
    });

    window.setTimeout(() => {
        if (dialog.isConnected && !dialog.open) {
            dialog.showModal();
            document.documentElement.classList.add('hf-announcement-open');
        }
    }, 700);
})();
