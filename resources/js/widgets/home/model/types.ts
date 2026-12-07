import type { Plant } from '@/entities/plant';
import type { Recipe } from '@/entities/recipe';
import type { Story } from '@/entities/story';

export type PlantPage = {
    data: Plant[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
};

export type HomePlantProps = {
    recommendations?: PlantPage;
};

export type HomeFavorite = {
    type: 'plant' | 'recipe';
    id: number;
    name: string;
    subtitle: string | null;
    image_url: string | null;
};

export type HomePageProps = {
    story?: Story[];
    plant?: HomePlantProps | null;
    recentFavorites?: HomeFavorite[];
    random?: { plant?: Plant | null; recipe?: Recipe | null };
};
