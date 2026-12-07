(function () {
    const reel = document.querySelector('.showreel');
    if (!reel) return;

    const slides = [...reel.querySelectorAll('.showreel__slide')];
    const dots = [...reel.querySelectorAll('.showreel__dot')];
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let current = 0;

    function show(index) {
        const oldVideo = slides[current].querySelector('video');
        oldVideo.pause();
        slides[current].classList.remove('is-active');
        slides[current].hidden = true;
        dots[current].classList.remove('is-active');
        dots[current].setAttribute('aria-selected', 'false');

        current = (index + slides.length) % slides.length;

        const slide = slides[current];
        const video = slide.querySelector('video');
        slide.hidden = false;
        slide.classList.add('is-active');
        dots[current].classList.add('is-active');
        dots[current].setAttribute('aria-selected', 'true');
        video.currentTime = 0;
        if (!reduceMotion) video.play().catch(() => {});
    }

    slides.forEach((slide) => {
        slide.querySelector('video').addEventListener('ended', () => show(current + 1));
    });
    reel.querySelector('.showreel__arrow--next').addEventListener('click', () => show(current + 1));
    reel.querySelector('.showreel__arrow--prev').addEventListener('click', () => show(current - 1));
    dots.forEach((dot) => dot.addEventListener('click', () => show(Number(dot.dataset.slide))));


    const first = slides[0].querySelector('video');
    if (reduceMotion) first.pause();
})();

(function () {
    const header = document.querySelector('.site-header');
    const reel = document.querySelector('.showreel');
    const card = document.querySelector('.stack-card');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!window.gsap || !window.ScrollTrigger || reduceMotion) {
        return;
    }

    gsap.registerPlugin(ScrollTrigger);

    gsap.timeline({
        scrollTrigger: {
            trigger: reel,
            start: () => 'top ' + header.offsetHeight,
            end: () => 'bottom ' + header.offsetHeight,
            scrub: true,
            pin: true,
            pinSpacing: false,
        },
    }).fromTo(reel, { scale: 1, autoAlpha: 1 }, {
        scale: 0.6,
        autoAlpha: 0,
        ease: 'none',
    });

    gsap.fromTo(card.querySelector('.hero'), { scale: 0.8, y: 80 }, {
        scale: 1,
        y: 0,
        ease: 'none',
        scrollTrigger: {
            trigger: card,
            start: 'top bottom',
            end: 'top 20%',
            scrub: true,
        },
    });
})();
