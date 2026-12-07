import { router } from '@inertiajs/vue3';
import type { InertiaForm } from '@inertiajs/vue3';
import type { RequestPayload, UseFormSubmitOptions, VisitOptions } from '@inertiajs/core';

export const updateProfile = (data: RequestPayload, options: VisitOptions = {}) => router.post('/settings/profile', data, options);
export const updatePassword = <T extends object>(form: InertiaForm<T>, options: UseFormSubmitOptions = {}) => form.put('/settings/password', options);
