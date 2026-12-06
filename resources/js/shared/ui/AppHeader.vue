<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref, useTemplateRef } from 'vue';
import { router } from '@inertiajs/vue3';
import { useAuthUser } from '@/entities/user';
import AppIcon from './AppIcon.vue';
import AppLink from './AppLink.vue';

const logoUrl = '/logo.svg';
const searchDraft = ref('');
const menuOpen = ref(false);
const avatarFailed = ref(false);
const menuRoot = useTemplateRef<HTMLElement>('menuRoot');
const { authUser, showAvatarImage, avatarSrc, accountInitials, isAdmin } = useAuthUser();

const displayName = computed(() => authUser.value?.name?.trim() || authUser.value?.username || '');
const displayUsername = computed(() => (authUser.value?.username ? `@${authUser.value.username}` : ''));
const showAvatar = computed(() => showAvatarImage.value && avatarSrc.value !== '' && !avatarFailed.value);

const menuItems = computed(() => {
    const items = [
        { label: 'Профиль', href: '/account' },
        { label: 'Уведомления', href: '/notifications' },
        { label: 'Настройки', href: '/settings' },
    ];

    if (isAdmin.value) {
        items.push({ label: 'Админка', href: '/admin' });
    }

    return items;
});

const submitSearch = (): void => {
    router.post('/catalog', { search: searchDraft.value.trim() }, {
        preserveScroll: false,
    });
};

const logout = (): void => {
    router.post('/logout', {}, {
        onFinish: closeMenu,
    });
};

const closeMenu = (): void => {
    menuOpen.value = false;
};

const onMenuFocusOut = (event: FocusEvent): void => {
    if (!menuRoot.value?.contains(event.relatedTarget as Node | null)) {
        menuOpen.value = false;
    }
};

const onPointerDown = (event: PointerEvent): void => {
    if (!menuRoot.value?.contains(event.target as Node)) {
        menuOpen.value = false;
    }
};

const onKeydown = (event: KeyboardEvent): void => {
    if (event.key === 'Escape') {
        menuOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('pointerdown', onPointerDown);
    document.addEventListener('keydown', onKeydown);
});

onUnmounted(() => {
    document.removeEventListener('pointerdown', onPointerDown);
    document.removeEventListener('keydown', onKeydown);
});
</script>

<template>
    <header class="sticky top-0 z-50 bg-white">
        <div class="mx-auto flex w-full max-w-7xl items-center gap-4 px-4 py-3 sm:gap-6 sm:px-6">
            <AppLink
                href="/"
                class="shrink-0 rounded-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1e3f3a]"
            >
                <img :src="logoUrl" alt="elfi_ros" class="h-12 w-12" />
            </AppLink>

            <form
                class="relative min-w-0 flex-1 max-w-xl"
                role="search"
                @submit.prevent="submitSearch"
            >
                <label class="sr-only" for="app-header-search">Поиск растений</label>
                <input
                    id="app-header-search"
                    v-model="searchDraft"
                    type="search"
                    name="search"
                    placeholder="Поиск растений"
                    autocomplete="off"
                    class="h-11 w-full rounded-full border border-[#d7e3de] bg-white pr-11 pl-5 text-sm text-[#1e3f3a] placeholder:text-[#8aa099] focus:border-[#1e3f3a] focus:outline-none"
                />
                <button
                    type="submit"
                    class="absolute top-1/2 right-3 -translate-y-1/2 text-[#1e3f3a]"
                    aria-label="Найти"
                >
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" aria-hidden="true">
                        <circle cx="11" cy="11" r="6.25" stroke="currentColor" stroke-width="1.8" />
                        <path stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="m16 16 4 4" />
                    </svg>
                </button>
            </form>

            <nav class="hidden items-center gap-8 text-[15px] text-[#1e3f3a] md:flex" aria-label="Основная навигация">
                <AppLink href="/catalog" class="transition-opacity hover:opacity-70">
                    Каталог
                </AppLink>
                <AppLink href="/favorites" class="whitespace-nowrap transition-opacity hover:opacity-70">
                    Конструктор &amp; Избранное
                </AppLink>
            </nav>

            <div
                v-if="authUser"
                ref="menuRoot"
                class="relative ml-auto shrink-0"
                @mouseenter="menuOpen = true"
                @mouseleave="menuOpen = false"
                @focusin="menuOpen = true"
                @focusout="onMenuFocusOut"
            >
                <button
                    type="button"
                    class="flex h-14 items-center gap-3 rounded-full bg-gradient-to-r from-[#1a4338] to-[#5b907b] py-1 pr-4 pl-1.5 text-white"
                    :aria-expanded="menuOpen"
                    aria-haspopup="menu"
                    @click="menuOpen = true"
                >
                    <img
                        v-if="showAvatar"
                        :src="avatarSrc"
                        alt=""
                        class="h-11 w-11 rounded-full object-cover ring-2 ring-white/80"
                        @error="avatarFailed = true"
                    />
                    <span
                        v-else
                        class="flex h-11 w-11 items-center justify-center rounded-full bg-[#e7f2ec] text-xs font-semibold text-[#1e3f3a] ring-2 ring-white/80"
                        aria-hidden="true"
                    >
                        {{ accountInitials }}
                    </span>
                    <span class="min-w-0 text-left leading-tight">
                        <span class="block max-w-32 truncate text-sm font-medium">{{ displayName }}</span>
                        <span class="block max-w-32 truncate text-xs text-white/75">{{ displayUsername }}</span>
                    </span>
                    <span class="transition-transform" :class="menuOpen ? '-rotate-90' : 'rotate-90'">
                        <AppIcon name="chevron" />
                    </span>
                </button>

                <div
                    class="absolute top-full right-0 z-50 pt-2"
                    :class="menuOpen ? '' : 'pointer-events-none'"
                >
                    <div
                        class="min-w-full rounded-[20px] bg-white px-5 py-3 shadow-[0_10px_28px_rgba(22,56,47,0.14)] transition duration-300 ease-out"
                        :class="menuOpen ? 'translate-y-0 opacity-100' : '-translate-y-1 opacity-0'"
                        role="menu"
                        :inert="!menuOpen"
                    >
                        <AppLink
                            v-for="item in menuItems"
                            :key="item.label"
                            :href="item.href"
                            role="menuitem"
                            class="block py-1 text-[15px] whitespace-nowrap text-[#1e3f3a] transition-opacity hover:opacity-70"
                            @click="closeMenu"
                        >
                            {{ item.label }}
                        </AppLink>
                        <button
                            type="button"
                            role="menuitem"
                            class="block w-full py-1 text-left text-[15px] whitespace-nowrap text-[#1e3f3a] transition-opacity hover:opacity-70"
                            @click="logout"
                        >
                            Выйти
                        </button>
                    </div>
                </div>
            </div>

            <AppLink
                v-else
                href="/login"
                class="ml-auto shrink-0 rounded-full border border-[#1e3f3a] px-5 py-2 text-sm text-[#1e3f3a] transition-colors hover:bg-[#f3f7f5]"
            >
                Войти
            </AppLink>
        </div>
    </header>
</template>
