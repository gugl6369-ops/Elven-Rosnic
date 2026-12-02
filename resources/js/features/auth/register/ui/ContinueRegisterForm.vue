<script setup lang="ts">
import { computed, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { useForm } from 'vee-validate';
import { toTypedSchema } from '@vee-validate/zod';
import { AppButton, AppInput } from '@/shared/ui';
import { registerSchemaRam } from '@/features/auth/register/lib/validates';

const defaultAvatarUrl = '/image/avatar-loading.svg';

const avatarPreview = ref(defaultAvatarUrl);
const submitting = ref(false);

const continueSchema = toTypedSchema(
    registerSchemaRam.innerType().pick({
        name: true,
        status: true,
        avatar: true,
    }),
);

const { defineField, handleSubmit, errors, meta, setErrors, setFieldValue } =
    useForm({
        validationSchema: continueSchema,
        initialValues: {
            name: '',
            status: '',
            avatar: null,
        },
    });

const [nameField, nameAttrs] = defineField('name');
const [statusField, statusAttrs] = defineField('status');

const name = computed({
    get: () => nameField.value ?? '',
    set: (value: string) => {
        nameField.value = value;
    },
});

const status = computed({
    get: () => statusField.value ?? '',
    set: (value: string) => {
        statusField.value = value;
    },
});

const onAvatarChange = (event: Event): void => {
    const file = (event.target as HTMLInputElement).files?.[0] ?? null;

    if (avatarPreview.value.startsWith('blob:')) {
        URL.revokeObjectURL(avatarPreview.value);
    }

    avatarPreview.value = file ? URL.createObjectURL(file) : defaultAvatarUrl;
    setFieldValue('avatar', file);
};

const onSubmit = handleSubmit((values) => {
    submitting.value = true;

    router.post(
        '/register/continue',
        {
            name: values.name ?? '',
            status: values.status ?? '',
            ...(values.avatar instanceof File ? { avatar: values.avatar } : {}),
        },
        {
            forceFormData: true,
            preserveScroll: true,
            onError: (serverErrors) => {
                setErrors(serverErrors);
            },
            onFinish: () => {
                submitting.value = false;
            },
        },
    );
});
</script>

<template>
    <form
        class="w-full h-full flex flex-col items-center justify-between gap-10 py-[15%]"
        novalidate
        @submit.prevent="onSubmit"
    >
        <h2 class="text-[46px] text-center">Создание профиля</h2>
        <div class="flex flex-col items-center gap-2 w-full">
            <label
                class="w-37.5 h-37.5 border-2 border-[#203f39] rounded-full bg-cover bg-center bg-no-repeat cursor-pointer"
                :class="{ 'border-red-600': errors.avatar }"
                :style="{ backgroundImage: `url('${avatarPreview}')` }"
            >
                <input
                    class="sr-only"
                    name="avatar"
                    type="file"
                    accept="image/*"
                    @change="onAvatarChange"
                />
            </label>
            <span
                v-if="errors.avatar"
                class="text-sm text-red-600 text-center"
            >
                {{ errors.avatar }}
            </span>
        </div>
        <div class="flex flex-col gap-7 w-full">
            <AppInput
                v-model="name"
                v-bind="nameAttrs"
                label="Имя"
                placeholder="Имя"
                :error="errors.name"
            />
            <AppInput
                v-model="status"
                v-bind="statusAttrs"
                label="Статус"
                placeholder="Статус"
                :error="errors.status"
            />
        </div>
        <AppButton type="submit" :disabled="!meta.valid || submitting">
            Сохранить
        </AppButton>
    </form>
</template>
