// Bootstrap removed
import { createIcons, icons } from 'lucide';
import AOS from 'aos';
import 'aos/dist/aos.css';
import { gsap } from 'gsap';
import Swiper from 'swiper';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

// Initialize Alpine Plugins if any (e.g. Focus, Collapse)
// import Alpine from 'alpinejs';
// window.Alpine = Alpine;
// Alpine.start(); // Handled by Livewire natively in v3

document.addEventListener('DOMContentLoaded', () => {
    // 1. Initialize Lucide Icons
    createIcons({ icons });

    // 2. Initialize AOS (Animate on Scroll)
    AOS.init({
        duration: 800,
        once: true,
        offset: 50,
        easing: 'ease-out-cubic'
    });

    // 3. Make GSAP and Swiper globally available if needed
    window.gsap = gsap;
    window.Swiper = Swiper;
});

// Also re-initialize icons when Livewire updates the DOM
document.addEventListener('livewire:navigated', () => {
    createIcons({ icons });
    AOS.refresh();
});

document.addEventListener('livewire:load', () => {
    createIcons({ icons });
});
