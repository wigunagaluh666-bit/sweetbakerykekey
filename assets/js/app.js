document.addEventListener('DOMContentLoaded', () => {
    const slides = [...document.querySelectorAll('.hero-slide')];
    const dots = [...document.querySelectorAll('.carousel-dots button')];
    let activeSlide = 0;
    let carouselTimer;

    const showSlide = (index) => {
        if (!slides.length) return;
        activeSlide = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => slide.classList.toggle('active', i === activeSlide));
        dots.forEach((dot, i) => dot.classList.toggle('active', i === activeSlide));
    };

    const restartCarousel = () => {
        window.clearInterval(carouselTimer);
        carouselTimer = window.setInterval(() => showSlide(activeSlide + 1), 5500);
    };

    document.querySelector('.carousel-next')?.addEventListener('click', () => {
        showSlide(activeSlide + 1);
        restartCarousel();
    });
    document.querySelector('.carousel-prev')?.addEventListener('click', () => {
        showSlide(activeSlide - 1);
        restartCarousel();
    });
    dots.forEach((dot, index) => dot.addEventListener('click', () => {
        showSlide(index);
        restartCarousel();
    }));
    if (slides.length > 1) restartCarousel();

    const menuToggle = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('.main-nav');
    menuToggle?.addEventListener('click', () => {
        const expanded = navigation?.classList.toggle('open') ?? false;
        menuToggle.setAttribute('aria-expanded', String(expanded));
    });
});
