import { router } from '@inertiajs/vue3';
import type { InertiaForm } from '@inertiajs/vue3';
import type { UseFormSubmitOptions } from '@inertiajs/core';

type StoryForm = { media: File | null; caption: string; link_url: string; active_from: string; active_until: string; is_active: boolean };

const utcDates = <T extends StoryForm>(data: T) => ({
    ...data,
    active_from: new Date(data.active_from).toISOString(),
    active_until: new Date(data.active_until).toISOString(),
});

export const createStory = (form: InertiaForm<StoryForm>, options: UseFormSubmitOptions) => {
    form.transform(utcDates);
    return form.post('/admin/stories', options);
};

export const updateStory = (id: number, form: InertiaForm<StoryForm>, options: UseFormSubmitOptions) => {
    form.transform((data) => ({ ...utcDates(data), _method: 'put' }));
    return form.post(`/admin/stories/${id}`, options);
};

export const deleteStory = (id: number, onFinish: () => void) =>
    router.delete(`/admin/stories/${id}`, { preserveScroll: true, onFinish });
