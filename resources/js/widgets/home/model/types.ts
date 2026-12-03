import type { Plant } from '@/entities/plant';
import type { Story } from '@/entities/story';

export type PlantPage = {
    data: Plant[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
};

export type HomePlantProps = {
    history?: Plant[];
    recommendations?: PlantPage;
};

export type HomePageProps = {
    story?: Story[];
    plant?: HomePlantProps | null;
};
