import { createInertiaApp, router } from '@inertiajs/react';
import { showToast } from './ui';

createInertiaApp({
    pages: { path: './pages', extension: '.tsx' },
    title: (title) => (title ? `${title} | e-majlis` : 'e-majlis'),
    progress: { color: '#b0522f' },
    strictMode: true,
});

router.on('flash', ({ detail }) => {
    if (detail.flash.done) showToast(`toast.${detail.flash.done}`);
});

router.on('networkError', () => {
    showToast('errors.network');
});

// Borang panjang: bawa staf ke medan pertama yang perlu dibetulkan.
router.on('error', () => {
    setTimeout(() => {
        const field = document.querySelector<HTMLElement>('dialog[open] [aria-invalid=true], [aria-invalid=true]');

        (field ?? document.querySelector('.error, .alert'))?.scrollIntoView({ block: 'center' });
        field?.focus({ preventScroll: true });
    }, 50);
});
