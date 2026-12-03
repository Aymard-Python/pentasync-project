document.addEventListener('DOMContentLoaded', function() {
    
    // 1. INITIALISATION AOS (Animations)
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 1000,
            once: true,
        });
    }

    // 2. INITIALISATION SWIPER (Slider Produits)
    // On vérifie si l'élément existe avant de lancer Swiper pour éviter les erreurs JS
    if (document.querySelector('.productsSwiper')) {
        const swiper = new Swiper('.productsSwiper', {
            loop: true,
            spaceBetween: 30,
            slidesPerView: 4,
            autoplay: {
                delay: 3000,
            },
            breakpoints: {
                320: { slidesPerView: 1 },
                768: { slidesPerView: 2 },
                992: { slidesPerView: 4 }
            }
        });
    }

    // 3. MENU MOBILE TOGGLE
    const toggle = document.querySelector('.mobile-toggle');
    const nav = document.querySelector('.main-menu');

    if (toggle && nav) {

        toggle.addEventListener('click', () => {

            nav.classList.toggle('active');

            toggle.classList.toggle('is-open');

        });

    }

});

