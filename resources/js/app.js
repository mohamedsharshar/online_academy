import './core';

const shouldLoadEffects = () => {
    const forceEnable = document.documentElement.dataset.enableEffects === 'true' ||
        document.body?.dataset.enableEffects === 'true';

    if (forceEnable) {
        return true;
    }

    // Auto-enable effects only when a page actually uses effects markup.
    return Boolean(document.querySelector('[data-aos], .swiper, .swiper-container, [data-lenis]'));
};

const loadEffects = async () => {
    try {
        await import('./effects');
    } catch (error) {
        console.warn('[effects] skipped due to runtime/import error:', error);
    }
};

document.addEventListener('DOMContentLoaded', () => {
    if (shouldLoadEffects()) {
        loadEffects();
    }
});
