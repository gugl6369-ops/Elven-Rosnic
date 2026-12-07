<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useAuthUser } from '@/entities/user';
import logoutIcon from '@/assets/icons/logout.svg';
import panelIcon from '@/assets/incons/panel.svg';
import cardsIcon from '@/assets/incons/cards.svg';
import usersIcon from '@/assets/incons/users.svg';
import recipesIcon from '@/assets/incons/recieps.svg';

const page = usePage();
const activeComponent = computed(() => page.component);
const { authUser, avatarSrc, showAvatarImage, accountInitials } = useAuthUser();

const navigation = [
    { label: 'Панель', href: '/admin', component: 'admin/DashboardPage', icon: panelIcon },
    { label: 'Карточки', href: '/admin/plants', component: 'admin/PlantsPage', icon: cardsIcon },
    { label: 'Пользователи', href: '/admin/users', component: 'admin/UsersPage', icon: usersIcon },
    { label: 'Рецепты', href: '/admin/recipes', component: 'admin/RecipesPage', icon: recipesIcon },
];

</script>

<template>
    <div class="grid min-h-dvh grid-cols-[294px_minmax(0,1fr)] gap-[26px] bg-white p-[10px] text-[#203f39] max-[1250px]:grid-cols-[250px_minmax(0,1fr)] max-[1250px]:gap-[18px] max-[900px]:block max-[900px]:p-0">
        <aside class="sticky top-[10px] grid h-[calc(100dvh-20px)] min-h-[650px] w-full grid-rows-[142px_auto_minmax(0,1fr)_auto] rounded-[22px] border-[3px] border-[#1d433b] bg-white px-6 py-[18px] pb-5 max-[1250px]:px-[18px] max-[900px]:sticky max-[900px]:top-0 max-[900px]:z-20 max-[900px]:block max-[900px]:h-auto max-[900px]:min-h-0 max-[900px]:w-auto max-[900px]:rounded-none max-[900px]:border-0 max-[900px]:border-b max-[900px]:border-b-[#1d433b] max-[900px]:px-[14px] max-[900px]:py-[10px]" aria-label="Навигация администратора">
            <Link href="/admin" class="grid h-[142px] w-full content-start justify-items-center pt-1 max-[900px]:hidden" aria-label="Панель Elfi">
                <img class="h-[98px] w-[98px] object-contain" src="/logo.svg" alt="Elfi" />
            </Link>

            <nav class="grid gap-3" aria-label="Разделы админки">
                <Link
                    v-for="item in navigation"
                    :key="item.href"
                    :href="item.href"
                    class="flex min-h-[54px] w-full items-center gap-4 rounded-[15px] px-[15px] text-left text-[#203f39] no-underline transition-colors hover:opa"
                    :class="activeComponent === item.component ? 'bg-[#1d433b] !text-white hover:bg-[#1d433b]' : ''"
                    :aria-current="activeComponent === item.component ? 'page' : undefined"
                >
                    <img :src="item.icon" class="h-8 w-8 shrink-0 object-contain max-[900px]:h-6 max-[900px]:w-6" :class="activeComponent === item.component ? 'brightness-0 invert' : ''" alt="" aria-hidden="true">
                    <span class="text-base max-[900px]:text-sm">{{ item.label }}</span>
                </Link>
            </nav>

            <div class="grid self-end gap-7 max-[900px]:hidden">
                <div class="flex min-w-0 items-center gap-3">
                    <img v-if="showAvatarImage && avatarSrc" class="h-16 w-16 shrink-0 rounded-full object-cover" :src="avatarSrc" alt="" />
                    <span v-else class="grid h-16 w-16 shrink-0 place-items-center rounded-full bg-[#e8f0ed] font-bold">{{ accountInitials }}</span>
                    <span class="grid min-w-0 flex-1 gap-0.5 [&_strong]:overflow-hidden [&_strong]:text-ellipsis [&_strong]:text-[15px] [&_strong]:font-medium [&_strong]:whitespace-nowrap [&_small]:overflow-hidden [&_small]:text-ellipsis [&_small]:text-sm [&_small]:whitespace-nowrap">
                        <strong>{{ authUser?.name || 'Администратор' }}</strong>
                        <small>@{{ authUser?.username }}</small>
                    </span>
                    <Link href="/" class="grid h-10 w-[34px] shrink-0 place-items-center text-[#1d6256]" aria-label="Выйти из админ-панели" title="Выйти из админ-панели">
                        <img :src="logoutIcon" class="h-7 w-7 object-contain" alt="" aria-hidden="true">
                    </Link>
                </div>
            </div>
        </aside>

        <main class="page-content-grid w-full max-w-7xl justify-self-center px-8 pt-[52px] pb-16 max-[1250px]:px-[18px] max-[900px]:px-5 max-[900px]:pt-8 max-[900px]:pb-12 max-[600px]:px-[14px] max-[600px]:pt-[26px] max-[600px]:pb-9"><slot /></main>
    </div>
</template>
