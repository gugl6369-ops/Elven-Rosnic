<script setup lang="ts">
import { computed, onBeforeUnmount, ref } from 'vue';
import { useForm } from 'vee-validate';
import { AppButton, AppInput } from '@/shared/ui';
import { profileSchema } from '@/features/settings/lib/profileSchema';
import { updateProfile } from '../api/settingsApi';

const props = defineProps<{ user: { name: string; username: string; status: string | null; avatar: string | null; tiktok: string | null; vk: string | null; telegram: string | null } }>();
const submitting = ref(false);
const profileName = (value: string | null, domain: RegExp): string => value
    ? value.trim().replace(domain, '').split(/[/?#]/)[0].replace(/^@/, '')
    : '';
const { defineField, errors, handleSubmit, setErrors, setFieldValue } = useForm({
    validationSchema: profileSchema,
    validateOnMount: true,
    initialValues: {
        name: props.user.name ?? '',
        username: props.user.username,
        status: props.user.status ?? '',
        tiktok: profileName(props.user.tiktok, /^https?:\/\/(?:www\.)?tiktok\.com\/@?/i),
        vk: profileName(props.user.vk, /^https?:\/\/(?:www\.)?vk\.com\//i),
        telegram: profileName(props.user.telegram, /^https?:\/\/(?:www\.)?t\.me\//i),
        avatar: null as File | null,
    },
});
const [nameField, nameAttrs] = defineField('name', { validateOnModelUpdate: true });
const [usernameField, usernameAttrs] = defineField('username', { validateOnModelUpdate: true });
const [statusField, statusAttrs] = defineField('status', { validateOnModelUpdate: true });
const [tiktokField, tiktokAttrs] = defineField('tiktok', { validateOnModelUpdate: true });
const [vkField, vkAttrs] = defineField('vk', { validateOnModelUpdate: true });
const [telegramField, telegramAttrs] = defineField('telegram', { validateOnModelUpdate: true });
const name = computed({ get: () => nameField.value ?? '', set: (value: string) => { nameField.value = value; } });
const username = computed({ get: () => usernameField.value ?? '', set: (value: string) => { usernameField.value = value; } });
const status = computed({ get: () => statusField.value ?? '', set: (value: string) => { statusField.value = value; } });
const tiktok = computed({ get: () => tiktokField.value ?? '', set: (value: string) => { tiktokField.value = value; } });
const vk = computed({ get: () => vkField.value ?? '', set: (value: string) => { vkField.value = value; } });
const telegram = computed({ get: () => telegramField.value ?? '', set: (value: string) => { telegramField.value = value; } });
const preview = ref(props.user.avatar ?? '');

const chooseAvatar = (event: Event): void => {
    const file = (event.target as HTMLInputElement).files?.[0] ?? null;
    if (preview.value.startsWith('blob:')) URL.revokeObjectURL(preview.value);
    setFieldValue('avatar', file, true);
    preview.value = file ? URL.createObjectURL(file) : props.user.avatar ?? '';
};

const showToast = (message: string): void => {
    window.dispatchEvent(new CustomEvent('app:toast', { detail: { message, type: 'error' } }));
};

const submit = handleSubmit((values) => {
    submitting.value = true;
    updateProfile({
        ...values,
        tiktok: values.tiktok ? `https://www.tiktok.com/@${values.tiktok}` : '',
        vk: values.vk ? `https://vk.com/${values.vk}` : '',
        telegram: values.telegram ? `https://t.me/${values.telegram}` : '',
        _method: 'put',
    }, {
        preserveScroll: true,
        forceFormData: true,
        onError: (serverErrors) => {
            setErrors(serverErrors);
            showToast(Object.values(serverErrors)[0] ?? 'Не удалось сохранить профиль. Попробуйте ещё раз.');
        },
        onFinish: () => { submitting.value = false; },
    });
}, () => showToast('Проверьте поля профиля и исправьте отмеченные ошибки.'));

onBeforeUnmount(() => { if (preview.value.startsWith('blob:')) URL.revokeObjectURL(preview.value); });
</script>

<template>
    <form class="grid gap-6" novalidate @submit.prevent="submit">
        <div class="flex items-center gap-4">
            <img v-if="preview" :src="preview" alt="Предпросмотр аватара" class="h-20 w-20 rounded-full border border-[#dfe7e3] object-cover">
            <label class="grid gap-2 text-sm text-[#444]">Аватар
                <input type="file" accept="image/jpeg,image/png,image/gif,image/webp" class="text-sm" @change="chooseAvatar">
                <span v-if="errors.avatar" class="text-sm text-red-600">{{ errors.avatar }}</span>
            </label>
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <AppInput v-model="name" v-bind="nameAttrs" label="Имя" placeholder="Ваше имя" :maxlength="255" :error="errors.name" required />
            <AppInput v-model="username" v-bind="usernameAttrs" label="Имя пользователя" placeholder="username" :minlength="3" :maxlength="30" :error="errors.username" required />
            <AppInput v-model="status" v-bind="statusAttrs" label="Статус" placeholder="Расскажите о себе" :maxlength="32" :error="errors.status" />
            <AppInput v-model="tiktok" v-bind="tiktokAttrs" label="TikTok" prefix="https://www.tiktok.com/@" prefix-class="pl-[175px]" placeholder="имя профиля" :maxlength="24" :error="errors.tiktok" />
            <AppInput v-model="vk" v-bind="vkAttrs" label="ВКонтакте" prefix="https://vk.com/" prefix-class="pl-[100px]" placeholder="имя или ID профиля" :maxlength="64" :error="errors.vk" />
            <AppInput v-model="telegram" v-bind="telegramAttrs" label="Telegram" prefix="https://t.me/" prefix-class="pl-[90px]" placeholder="имя профиля" :maxlength="32" :error="errors.telegram" />
        </div>
        <AppButton type="submit" :disabled="submitting" class="sm:max-w-56">
            {{ submitting ? 'Сохраняем…' : 'Сохранить профиль' }}
        </AppButton>
    </form>
</template>
