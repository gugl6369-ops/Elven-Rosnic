import { router } from '@inertiajs/vue3';

export const filterCatalog = (tagId: number | null, search = '') => router.get('/catalog', {
    search: search || undefined,
    tag: tagId ?? undefined,
}, { preserveScroll: true });

export const searchCatalog = (search: string, onFinish?: () => void) =>
    router.post('/catalog', { search }, { preserveScroll: false, onFinish });
