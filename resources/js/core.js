import { createIcons, icons } from 'lucide';

const renderLucideIcons = () => {
    try {
        createIcons({ icons });
    } catch (error) {
        console.warn('[core] lucide icon render failed:', error);
    }
};

document.addEventListener('DOMContentLoaded', renderLucideIcons);
document.addEventListener('livewire:navigated', renderLucideIcons);
