import html2canvas from 'html2canvas';
import { jsPDF } from 'jspdf';
window.html2canvas = html2canvas;
window.jsPDF = jsPDF;

import './core';
import './form-draft';
import './livewire-draft';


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

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allow your team to quickly build robust real-time web applications.
 */

import './echo';
