import { usePage } from '@inertiajs/vue3';
import { defineStore, storeToRefs } from 'pinia';
import { computed } from 'vue';
import type { AuthUser } from '@/entities/user/types';

export const useUserStore = defineStore('user', () => {
    const page = usePage();

    const authUser = computed(() => {
        const auth = page.props.auth as { user: AuthUser | null } | undefined;

        return auth?.user ?? null;
    });
    const isAuthenticated = computed(() => authUser.value !== null);
    const isAdmin = computed(() => authUser.value?.is_admin === true);

    const avatarSrc = computed(() => authUser.value?.avatar ?? '');
    const showAvatarImage = computed(() => avatarSrc.value !== '');

    const accountInitials = computed(() => {
        const source = (authUser.value?.name?.trim() || authUser.value?.username || '').trim();
        const parts = source.split(/\s+/).filter(Boolean);

        if (parts.length >= 2) {
            return `${parts[0][0] ?? ''}${parts[1][0] ?? ''}`.toUpperCase();
        }

        return source.slice(0, 2).toUpperCase();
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

export const useAuthUser = () => {
    return storeToRefs(useUserStore());
};
