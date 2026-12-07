import { router } from '@inertiajs/vue3';
import type { VisitOptions } from '@inertiajs/core';
import type { PolePlant } from '../model/types';

export const savePole = (plants: PolePlant[], background: File | null, options: VisitOptions = {}) =>
    router.post('/account/pole', { plants, background }, { ...options, forceFormData: Boolean(background) });
