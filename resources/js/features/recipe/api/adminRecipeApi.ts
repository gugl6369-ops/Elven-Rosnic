import { router } from '@inertiajs/vue3';
import type { InertiaForm } from '@inertiajs/vue3';
import type { UseFormSubmitOptions } from '@inertiajs/core';

type RecipeForm = { name: string; additional: string; description: string; advice: string; recipe: string; healthy: string; image: File | null; ingredients: { name: string; amount: string; plant_id?: number }[]; plant_ids: number[]; tag_ids: number[] };

export const saveRecipe = (form: InertiaForm<RecipeForm>, id: number | null, options: UseFormSubmitOptions) => {
    form.transform((data) => id ? { ...data, _method: 'put' } : data);
    return form.post(id ? `/admin/recipes/${id}` : '/admin/recipes', { ...options, forceFormData: true });
};

export const deleteRecipe = (id: number, onFinish: () => void) =>
    router.delete(`/admin/recipes/${id}`, { preserveScroll: true, onFinish });
