import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { useAuthUser } from '@/entities/user';
import { deleteFavorite } from '../api/favoriteApi';

type FavoriteItem = { id: number; is_favorite?: boolean; favorites_count?: number };
type FavoriteType = 'plant' | 'recipe';

export const useFavoriteToggle = () => {
    const { authUser } = useAuthUser();
    const processing = ref(false);

    const toggle = (item: FavoriteItem, type: FavoriteType): void => {
        if (!authUser.value) return void router.visit('/login');
        if (processing.value) return;
        processing.value = true;

        const payload = type === 'plant' ? { plant_id: item.id } : { recipe_id: item.id };
        const update = () => {
            item.is_favorite = !item.is_favorite;
            item.favorites_count = Math.max(0, (item.favorites_count ?? 0) + (item.is_favorite ? 1 : -1));
        };
        const finish = () => { processing.value = false; };

        if (item.is_favorite) {
            deleteFavorite(payload).then((removed) => removed && update()).finally(finish);
            return;
        }

        router.post('/favorites', payload, { preserveScroll: true, onSuccess: update, onFinish: finish });
    };

    return { processing, toggle };
};
