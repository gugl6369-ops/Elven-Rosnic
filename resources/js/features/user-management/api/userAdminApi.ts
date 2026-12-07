import { router } from '@inertiajs/vue3';
import type { VisitOptions } from '@inertiajs/core';

export const changeUserRole = (id: number, options: VisitOptions = {}) => router.post(`/admin/users/${id}`, {}, options);
export const toggleUserBlock = (id: number, options: VisitOptions = {}) => router.post(`/admin/users/${id}/block`, {}, options);
