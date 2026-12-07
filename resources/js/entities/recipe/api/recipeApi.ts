import { router } from '@inertiajs/vue3';

export const openRecipe = (id: number) => router.visit(`/recipe/${id}`);
export const addRecipeFavorite = (id: number, onSuccess: () => void, onFinish: () => void) =>
    router.post('/favorites', { recipe_id: id }, { preserveScroll: true, onSuccess, onFinish });
