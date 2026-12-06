<script setup lang="ts">
import { AppLink } from '@/shared/ui';
import { PasswordChangeForm } from '@/features/settings';
</script>

<template>
    <main class="min-h-[calc(100dvh-4.5rem)] bg-[#f5f7f6] px-4 py-8 text-[#203f39] sm:px-6 sm:py-12">
        <div class="mx-auto max-w-4xl">
            <AppLink href="/account" class="text-sm text-[#52736b] hover:text-[#203f39]">
                ← Вернуться в профиль
            </AppLink>
            <h1 class="mt-4 text-3xl font-semibold">Настройки</h1>

            <section class="mt-8 rounded-3xl bg-white p-5 shadow-sm sm:p-8">
                <div class="mb-7 border-b border-[#e5ece9] pb-5">
                    <h2 class="text-xl font-medium">Безопасность</h2>
                    <p class="mt-2 text-sm text-[#71827d]">Обновите пароль для входа в аккаунт.</p>
                </div>
                <PasswordChangeForm />
            </section>
        </div>
    </main>
</template>
