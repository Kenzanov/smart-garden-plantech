import '@fontsource/inter/latin-400.css';
import '@fontsource/inter/latin-500.css';
import '@fontsource/inter/latin-600.css';
import '@fontsource/cormorant-garamond/latin-300.css';
import '@fontsource/cormorant-garamond/latin-500.css';
import '@fontsource/cormorant-garamond/latin-600.css';

import Chart from 'chart.js/auto';

window.Chart = Chart;
window.isDev = import.meta.env.DEV;

document.addEventListener('alpine:init', () => {
    Alpine.directive('toast', (el) => {});
});

document.addEventListener('DOMContentLoaded', () => {
    document.addEventListener('show-toast', (e) => {
        const detail = e.detail || { type: 'info', message: '', duration: 5000 };
        const toastEvent = new CustomEvent('add-toast', { detail });
        document.dispatchEvent(toastEvent);
    });
});