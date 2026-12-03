import type { Plant } from '@/entities/plant';
import type { Recipe } from '@/entities/recipe';

export type FavoritePageProps = {
    plant?: Plant[] | null;
    recipe?: Recipe[] | null;
};

export type FavoriteSort = 'asc' | 'desc';
