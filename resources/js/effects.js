import AOS from 'aos';
import 'aos/dist/aos.css';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Swiper from 'swiper';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import Lenis from 'lenis';

const initAOS = () => {
    if (!document.querySelector('[data-aos]')) {
        return;
    }

    AOS.init({
        once: true,
        offset: 50,
        duration: 800,
        easing: 'ease-in-out-cubic',
    });
};

const initLenis = () => {
    const forceEnable = document.documentElement.dataset.enableEffects === 'true' ||
        document.body?.dataset.enableEffects === 'true';

    if (!forceEnable && !document.querySelector('[data-lenis]')) {
        return;
    }

    const lenis = new Lenis({
        duration: 1.2,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        direction: 'vertical',
        gestureDirection: 'vertical',
        smooth: true,
        mouseMultiplier: 1,
        smoothTouch: false,
        touchMultiplier: 2,
        infinite: false,
    });

    const raf = (time) => {
        lenis.raf(time);
        requestAnimationFrame(raf);
    };

    requestAnimationFrame(raf);

    gsap.registerPlugin(ScrollTrigger);
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
    });
    gsap.ticker.lagSmoothing(0, 0);

    window.gsap = gsap;
    window.ScrollTrigger = ScrollTrigger;
};

const initSwiper = () => {
    if (!document.querySelector('.swiper, .swiper-container')) {
        return;
    }

    window.Swiper = Swiper;
};

const initEffects = () => {
    try {
        initAOS();
        initLenis();
        initSwiper();
    } catch (error) {
        console.warn('[effects] initialization failed:', error);
    }
};

document.addEventListener('DOMContentLoaded', initEffects);
document.addEventListener('livewire:navigated', initEffects);
