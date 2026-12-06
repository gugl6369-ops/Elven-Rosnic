<script setup lang="ts">
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { AppButton, AppInput } from '@/shared/ui';

const saved = ref(false);
const form = useForm({
    old_password: '',
    password: '',
    password_confirmation: '',
});

const submit = (): void => {
    saved.value = false;
    form.put('/settings/password', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            saved.value = true;
        },
    });
};
</script>

<template>
    <form class="flex flex-col gap-6" @submit.prevent="submit">
        <AppInput
            v-model="form.old_password"
            label="Старый пароль"
            placeholder="Введите старый пароль"
            type="password"
            autocomplete="current-password"
            :error="form.errors.old_password"
            required
        />
        <div class="grid gap-6 sm:grid-cols-2">
            <AppInput
                v-model="form.password"
                label="Новый пароль"
                placeholder="Не менее 8 символов"
                type="password"
                autocomplete="new-password"
                :minlength="8"
                :maxlength="25"
                :error="form.errors.password"
                required
            />
            <AppInput
                v-model="form.password_confirmation"
                label="Повторите новый пароль"
                placeholder="Введите пароль ещё раз"
                type="password"
                autocomplete="new-password"
                :minlength="8"
                :maxlength="25"
                :error="form.errors.password_confirmation"
                required
            />
        </div>

        <p class="text-sm text-[#71827d]">
            Пароль: от 8 до 25 символов, латинская строчная буква, цифра и специальный символ.
        </p>
        <p v-if="saved" role="status" class="text-sm font-medium text-[#21483f]">
            Пароль успешно изменён.
        </p>
        <AppButton type="submit" :disabled="form.processing" class="sm:max-w-56">
            {{ form.processing ? 'Сохраняем…' : 'Изменить пароль' }}
        </AppButton>
    </form>
</template>
