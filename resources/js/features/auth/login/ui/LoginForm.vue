<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { login } from '../../api/authApi';

import { AppInput, AppLink, AppButton } from '@/shared/ui/';

const form = useForm({
    login: '',
    password: '',
    remember: false,
});

const submit = (): void => {
    login(form, {
        onSuccess: () => form.reset('password'),
        onError: (errors) => console.log('Ошибки валидации', errors),
    });
};
</script>

<template>
    <form
        class="flex flex-col gap-7 w-full"
        novalidate
        @submit.prevent="submit"
    >
        <div class="flex flex-col gap-7 w-full">
            <AppInput
                v-model="form.login"
                label="Логин"
                placeholder="Логин"
                :error="form.errors.login"
            />
            <AppInput
                v-model="form.password"
                label="Пароль"
                type="password"
                placeholder="Пароль"
                :error="form.errors.password"
            />
        </div>
        <div class="flex justify-between w-full pt-19.5 pb-16.25">
            <label class="text-[#203f39]">
                <input v-model="form.remember" type="checkbox" />
                Запомнить меня
            </label>
            <p class="text-[#203f39]">Забыли пароль?</p>
        </div>
        <div class="flex flex-col w-full gap-12.5">
            <AppButton type="submit" :disabled="form.processing">
                Войти
            </AppButton>
            <AppLink href="/register" class="text-end text-[#203f39]">
                Зарегистрироваться
            </AppLink>
        </div>
    </form>
</template>
