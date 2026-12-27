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
