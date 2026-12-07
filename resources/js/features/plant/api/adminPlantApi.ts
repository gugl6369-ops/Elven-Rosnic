import { router } from '@inertiajs/vue3';
import type { InertiaForm } from '@inertiajs/vue3';
import type { UseFormSubmitOptions, VisitOptions } from '@inertiajs/core';

type PlantForm = { genus_id: number | null; name: string; image: File | null; description: string; tag_ids: number[] };

export const getPlantOptions = async () => {
    const response = await fetch('/admin/plants/create-options', { headers: { Accept: 'application/json' } });
    if (!response.ok) throw new Error('Не удалось загрузить параметры растений.');
    return response.json();
};

export const savePlant = (form: InertiaForm<PlantForm>, id: number | null, options: UseFormSubmitOptions) => {
    form.transform((data) => id ? { ...data, _method: 'put' } : data);
    return form.post(id ? `/admin/plants/${id}` : '/admin/plants', options);
};

export const deletePlant = (id: number, options: VisitOptions = {}) => router.delete('/admin/plants', {
    data: { plant: id }, preserveScroll: true, ...options,
});
