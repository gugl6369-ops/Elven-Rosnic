import { router } from '@inertiajs/vue3';

export const loadHomePage = (page: number, onFinish: () => void) => router.get('/', { page }, {
    preserveScroll: true,
    preserveState: true,
    preserveUrl: true,
    only: ['plant'],
    onFinish,
});

export const resetHomePage = () => router.get('/', {}, { replace: true, preserveState: false, preserveScroll: false });
