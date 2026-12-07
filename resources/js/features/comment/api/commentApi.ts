import { router } from '@inertiajs/vue3';
import type { VisitOptions } from '@inertiajs/core';

export const sendComment = (data: { entity_type: string; entity_id: number; content: string }, options: VisitOptions = {}) =>
    router.post('/comment', data, options);

export const removeComment = (id: number, options: VisitOptions = {}) =>
    router.delete('/comment', { ...options, data: { comment: id } });

export const sendReaction = (data: { comment_id: number; reaction_type: 'like' | 'dislike' }, options: VisitOptions = {}) =>
    router.post('/reaction', data, options);
