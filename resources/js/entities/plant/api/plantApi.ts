import { router } from '@inertiajs/vue3';

export const openPlant = (id: number) => router.visit(`/plant/${id}`);
export const returnHome = () => router.visit('/');
export const selectPlant = (id: number) => router.get(`/plant/${id}`, {}, { preserveState: true, preserveScroll: true });
export const sortPlantComments = (id: number, sort: string) => router.get(`/plant/${id}`, { comment_sort: sort }, { preserveScroll: true });

export const addPlantFavorite = (id: number, onSuccess: () => void, onFinish: () => void) =>
    router.post('/favorites', { plant_id: id }, { preserveScroll: true, onSuccess, onFinish });
