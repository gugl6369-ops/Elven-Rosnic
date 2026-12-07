import { usePage } from '@inertiajs/vue3';
import { defineStore, storeToRefs } from 'pinia';
import { computed } from 'vue';
import type { AuthUser } from '@/entities/user/types';

export const useUserStore = defineStore('user', () => {
    const page = usePage();

    const authUser = computed(() =>
        (page.props.auth as { user?: AuthUser | null } | undefined)?.user ?? null,
    );
    const isAuthenticated = computed(() => authUser.value !== null);
    const isAdmin = computed(() => authUser.value?.is_admin === true);

    const avatarSrc = computed(() => authUser.value?.avatar ?? '');
    const showAvatarImage = computed(() => avatarSrc.value !== '');

    const accountInitials = computed(() => {
        const source = (authUser.value?.name?.trim() || authUser.value?.username || '').trim();
        const [first, second] = source.split(/\s+/);
        return second ? `${first?.[0] ?? ''}${second[0]}`.toUpperCase() : source.slice(0, 2).toUpperCase();
    });

    return {
        authUser,
        isAuthenticated,
        isAdmin,
        avatarSrc,
        showAvatarImage,
        accountInitials,
    };
});

export const useAuthUser = () => storeToRefs(useUserStore());
