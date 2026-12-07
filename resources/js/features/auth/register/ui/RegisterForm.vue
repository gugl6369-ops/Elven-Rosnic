<script setup lang="ts">
import { ref } from 'vue';
import { useForm } from 'vee-validate';
import { AppButton, AppInput, AppLink } from '@/shared/ui';
import { registerSchema } from '@/features/auth/register/lib/validates';
import { openRegistrationProfile, registerUser } from '../../api/authApi';

const agreed = ref(false);
const agreedError = ref<string>();
const submitting = ref(false);

const { defineField, handleSubmit, errors, meta, setErrors } = useForm({
    validationSchema: registerSchema,
});

const [email, emailAttrs] = defineField('email');
const [username, usernameAttrs] = defineField('username');
const [password, passwordAttrs] = defineField('password');
const [confirmPassword, confirmPasswordAttrs] = defineField('confirmPassword');

const agreementMessage =
    'Нужно согласиться с Политикой конфиденциальности и Условиями пользования';

const onSubmit = handleSubmit((values) => {
    if (!agreed.value) {
        agreedError.value = agreementMessage;

        return;
    }

    agreedError.value = undefined;
    submitting.value = true;

    registerUser(
        {
            email: values.email,
            username: values.username,
            password: values.password,
            password_confirmation: values.confirmPassword,
        },
        {
            onSuccess: () => {
                openRegistrationProfile();
            },
            onError: (serverErrors) => {
                setErrors({
                    email: serverErrors.email,
                    username: serverErrors.username,
                    password: serverErrors.password,
                    confirmPassword: serverErrors.password_confirmation,
                });
            },
            onFinish: () => {
                submitting.value = false;
            },
        },
    );
});

const submit = (event: Event): void => {
    agreedError.value = agreed.value ? undefined : agreementMessage;
    void onSubmit(event);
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
                v-model="email"
                v-bind="emailAttrs"
                label="Почта"
                placeholder="Почта"
                :error="errors.email"
            />
            <label class="flex flex-col gap-2 w-full">
                <span class="text-sm text-[#444444]">Уникальное имя</span>
                <span class="flex items-center gap-1 w-full">
                    @
                    <input
                        v-model="username"
                        v-bind="usernameAttrs"
                        class="flex-1 border-b border-[#808080] bg-transparent text-sm text-[#203f39] outline-none py-1"
                        :class="{ 'border-red-600': errors.username }"
                        type="text"
                        placeholder="Уникальное имя"
                    />
                </span>
                <span v-if="errors.username" class="text-sm text-red-600">
                    {{ errors.username }}
                </span>
            </label>
            <AppInput
                v-model="password"
                v-bind="passwordAttrs"
                label="Пароль"
                type="password"
                placeholder="Пароль"
                :error="errors.password"
            />
            <AppInput
                v-model="confirmPassword"
                v-bind="confirmPasswordAttrs"
                label="Повторите пароль"
                type="password"
                placeholder="Повторите пароль"
                :error="errors.confirmPassword"
            />
        </div>
        <div class="flex flex-col gap-2 w-full py-12.5">
            <div class="flex gap-3 items-start w-full">
                <input
                    id="register-agreement"
                    v-model="agreed"
                    type="checkbox"
                    required
                />
                <label
                    for="register-agreement"
                    class="text-[#203f39] max-w-[80%]"
                >
                    Я соглашаюсь с Политикой конфиденциальности и Условиями
                    пользования
                </label>
            </div>
            <span v-if="agreedError" class="text-sm text-red-600">
                {{ agreedError }}
            </span>
        </div>
        <div class="flex flex-col gap-7 w-full gap-[50px]">
            <AppButton type="submit" :disabled="!meta.valid || submitting">
                Зарегистрироваться
            </AppButton>
            <AppLink href="/login" class="text-end text-[#203f39]">
                войти
            </AppLink>
        </div>
    </form>
</template>
