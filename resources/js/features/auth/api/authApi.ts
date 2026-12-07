import { router } from '@inertiajs/vue3';
import type { InertiaForm } from '@inertiajs/vue3';
import type { RequestPayload, UseFormSubmitOptions, VisitOptions } from '@inertiajs/core';

export const logout = (onFinish?: () => void) => router.post('/logout', {}, { onFinish });
type LoginForm = { login: string; password: string; remember: boolean };
export const login = (form: InertiaForm<LoginForm>, options: UseFormSubmitOptions = {}) => form.post('/login', options);
export const continueRegistration = (data: RequestPayload, options: VisitOptions = {}) => router.post('/register/continue', data, options);
export const registerUser = (data: RequestPayload, options: VisitOptions = {}) => router.post('/register', data, options);
export const openRegistrationProfile = () => router.visit('/register/continue');
