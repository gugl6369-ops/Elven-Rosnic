<script setup lang="ts">
import { AppLink } from '@/shared/ui';
import { PasswordChangeForm, ProfileSettingsForm } from '@/features/settings';

const props = defineProps<{ user: { name: string; username: string; status: string | null; avatar: string | null; tiktok: string | null; vk: string | null; telegram: string | null } }>();
</script>

<template>
    <main class="page-shell min-h-[calc(100dvh-4.5rem)] bg-[#f5f7f6] py-8 text-[#203f39] sm:py-12">
        <div class="page-container-narrow page-content-grid content-start gap-8">
            <AppLink href="/account" class="text-sm text-[#52736b] hover:text-[#203f39]">
                ← Вернуться в профиль
            </AppLink>
            <h1 class="pt-4 text-3xl font-semibold">Настройки</h1>

            <section class="grid gap-7 rounded-3xl bg-white p-5 shadow-sm sm:p-8">
                <div class="grid gap-2 border-b border-[#e5ece9] pb-5">
                    <h2 class="text-xl font-medium">Профиль</h2>
                    <p class="text-sm text-[#71827d]">Обновите имя, аватар и ссылки на социальные сети.</p>
                </div>
                <ProfileSettingsForm :user="props.user" />
            </section>

            <section class="grid gap-7 rounded-3xl bg-white p-5 shadow-sm sm:p-8">
                <div class="grid gap-2 border-b border-[#e5ece9] pb-5">
                    <h2 class="text-xl font-medium">Безопасность</h2>
                    <p class="text-sm text-[#71827d]">Обновите пароль для входа в аккаунт.</p>
                </div>
                <PasswordChangeForm />
            </section>
        </div>
    </main>
</template>
