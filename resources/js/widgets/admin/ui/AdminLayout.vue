<script setup lang="ts">
import { router, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useAuthUser } from '@/entities/user';

const page = usePage();
const activeComponent = computed(() => page.component);
const { authUser, avatarSrc, showAvatarImage, accountInitials } = useAuthUser();

const navigation = [
    { label: 'Панель', href: '/admin', component: 'admin/DashboardPage', icon: 'panel' },
    { label: 'Карточки', href: '/admin/plants', component: 'admin/PlantsPage', icon: 'cards' },
    { label: 'Рецепты', href: '/admin/recipes', component: 'admin/RecipesPage', icon: 'recipes' },
    { label: 'Истории', href: '/admin/stories', component: 'admin/StoriesPage', icon: 'stories' },
    { label: 'Пользователи', href: '/admin/users', component: 'admin/UsersPage', icon: 'users' },
];

const logout = (): void => router.post('/logout');
</script>

<template>
    <div class="admin-shell">
        <aside class="admin-sidebar" aria-label="Навигация администратора">
            <Link href="/admin" class="admin-brand" aria-label="Панель Elfi">
                <img src="/logo.svg" alt="Elfi" />
            </Link>

            <nav class="admin-nav" aria-label="Разделы админки">
                <Link
                    v-for="item in navigation"
                    :key="item.href"
                    :href="item.href"
                    class="admin-nav__item"
                    :class="{ 'admin-nav__item--active': activeComponent === item.component }"
                    :aria-current="activeComponent === item.component ? 'page' : undefined"
                >
                    <svg v-if="item.icon === 'panel'" viewBox="0 0 32 32" aria-hidden="true">
                        <path d="m9 2 7 7-7 7-7-7 7-7Zm14 0 7 7-7 7-7-7 7-7ZM9 16l7 7-7 7-7-7 7-7Zm14 0 7 7-7 7-7-7 7-7Z" />
                    </svg>
                    <svg v-else-if="item.icon === 'cards'" viewBox="0 0 32 32" aria-hidden="true">
                        <rect x="5" y="5" width="17" height="22" rx="3" transform="rotate(-10 5 5)" />
                        <rect x="12" y="4" width="17" height="22" rx="3" transform="rotate(12 12 4)" />
                    </svg>
                    <svg v-else-if="item.icon === 'recipes'" viewBox="0 0 32 32" aria-hidden="true">
                        <path d="M3 5a3 3 0 0 1 3-3h8a5 5 0 0 1 5 5v23a5 5 0 0 0-5-5H6a3 3 0 0 0-3 3V5Zm26 0a3 3 0 0 0-3-3h-5v23a5 5 0 0 1 5-5h3V5Z" />
                    </svg>
                    <svg v-else-if="item.icon === 'stories'" viewBox="0 0 32 32" aria-hidden="true">
                        <rect x="3" y="4" width="26" height="24" rx="6" /><circle cx="11" cy="12" r="3" /><path d="m5 25 8-8 5 5 4-4 5 5" />
                    </svg>
                    <svg v-else viewBox="0 0 32 32" aria-hidden="true">
                        <circle cx="16" cy="9" r="6" />
                        <path d="M4 28v-3a10 10 0 0 1 20 0v3H4Zm22-16a5 5 0 1 0-1-9 8 8 0 0 1 0 9Zm2 16v-3a10 10 0 0 0-4-8 8 8 0 0 1 8 8v3h-4Z" />
                    </svg>
                    <span>{{ item.label }}</span>
                </Link>
            </nav>

            <div class="admin-sidebar__bottom">
                <Link
                    href="/admin/reports"
                    class="admin-report-button"
                    :class="{ 'admin-report-button--active': activeComponent === 'admin/ReportsPage' }"
                    :aria-current="activeComponent === 'admin/ReportsPage' ? 'page' : undefined"
                >
                    <svg viewBox="0 0 32 32" aria-hidden="true">
                        <path d="M11 4V1m10 3V1M8 8h16l3 5v11H5V13l3-5Zm-3 6h22M11 24v4m10-4v4M2 28h28" />
                        <circle cx="12" cy="16" r="1" /><circle cx="20" cy="16" r="1" />
                    </svg>
                    <span>Жалобы</span>
                </Link>

                <div class="admin-profile">
                    <img v-if="showAvatarImage && avatarSrc" :src="avatarSrc" alt="" />
                    <span v-else class="admin-profile__initials">{{ accountInitials }}</span>
                    <span class="admin-profile__text">
                        <strong>{{ authUser?.name || 'Администратор' }}</strong>
                        <small>@{{ authUser?.username }}</small>
                    </span>
                    <button type="button" class="admin-logout" aria-label="Выйти из аккаунта" title="Выйти" @click="logout">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M14 4h5a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-5M10 8l4 4-4 4m4-4H3" />
                        </svg>
                    </button>
                </div>
            </div>
        </aside>

        <main class="admin-main"><slot /></main>
    </div>
</template>

<style>
.admin-shell {
    --admin-ink: #203f39;
    --admin-green: #1d433b;
    display: flex;
    min-height: 100dvh;
    background: #fff;
    color: var(--admin-ink);
}
.admin-sidebar {
    position: sticky;
    top: 10px;
    display: flex;
    flex: 0 0 294px;
    flex-direction: column;
    height: calc(100dvh - 20px);
    min-height: 650px;
    margin: 10px 0 10px 10px;
    padding: 18px 24px 20px;
    border: 3px solid var(--admin-green);
    border-radius: 22px;
    background: #fff;
}
.admin-brand { display: grid; width: 100%; height: 142px; place-items: start center; padding-top: 4px; }
.admin-brand img { width: 98px; height: 98px; object-fit: contain; }
.admin-nav { display: grid; gap: 12px; }
.admin-nav__item, .admin-report-button {
    display: flex; width: 100%; min-height: 54px; align-items: center; gap: 16px; padding: 0 15px;
    border: 0; border-radius: 15px; background: transparent; color: var(--admin-ink); text-decoration: none;
    cursor: pointer; text-align: left; transition: background .18s ease, color .18s ease;
}
.admin-nav__item:hover { background: #f1f5f3; }
.admin-nav__item--active { background: var(--admin-green); color: #fff; }
.admin-nav__item span, .admin-report-button span { font-size: 16px; }
.admin-nav__item svg, .admin-report-button svg { width: 32px; height: 32px; flex: 0 0 32px; fill: none; stroke: currentColor; stroke-width: 1.65; stroke-linecap: round; stroke-linejoin: round; }
.admin-sidebar__bottom { display: grid; gap: 28px; margin-top: auto; }
.admin-report-button { min-height: 54px; background: #bc3034; color: white; }
.admin-report-button:hover, .admin-report-button--active { background: #a7262a; }
.admin-profile { display: flex; align-items: center; gap: 12px; min-width: 0; }
.admin-profile > img, .admin-profile__initials { width: 64px; height: 64px; flex: 0 0 64px; border-radius: 50%; object-fit: cover; }
.admin-profile__initials { display: grid; place-items: center; background: #e8f0ed; font-weight: 700; }
.admin-profile__text { display: grid; min-width: 0; flex: 1; gap: 2px; }
.admin-profile__text strong, .admin-profile__text small { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.admin-profile__text strong { font-size: 15px; font-weight: 500; }
.admin-profile__text small { font-size: 14px; }
.admin-logout { display: grid; width: 34px; height: 40px; flex: 0 0 34px; place-items: center; border: 0; background: none; color: #c52e32; cursor: pointer; }
.admin-logout svg { width: 28px; height: 28px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
.admin-main { width: min(100% - 340px, 1360px); margin: 0 auto; padding: 52px 32px 64px; }
@media (max-width: 1250px) {
    .admin-sidebar { flex-basis: 250px; padding-right: 18px; padding-left: 18px; }
    .admin-main { width: min(100% - 285px, 1100px); padding-right: 18px; padding-left: 18px; }
}
@media (max-width: 900px) {
    .admin-shell { display: block; }
    .admin-sidebar { position: sticky; z-index: 20; top: 0; width: auto; height: auto; min-height: 0; margin: 0; padding: 10px 14px; border-width: 0 0 1px; border-radius: 0; }
    .admin-brand, .admin-sidebar__bottom { display: none; }
    .admin-nav { display: flex; gap: 8px; overflow-x: auto; }
    .admin-nav__item { width: auto; min-width: max-content; min-height: 44px; gap: 8px; padding: 0 12px; }
    .admin-nav__item svg { width: 24px; height: 24px; flex-basis: 24px; }
    .admin-main { width: 100%; padding: 32px 20px 48px; }
}
@media (max-width: 600px) { .admin-main { padding: 26px 14px 36px; } }
</style>
