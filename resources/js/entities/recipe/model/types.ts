export type Recipe = {
    id: number;
    name: string;
    additional: string | null;
    image_url: string | null;
    favorites_count?: number;
    is_favorite?: boolean;
    added_at?: string | null;
    description?: string | null;
    advice?: string | null;
    recipe?: string;
    healthy?: string;
    ingredients?: { name: string; amount: string; plant_id?: number }[];
    plants?: { id: number; name: string; image_url?: string | null; genus_id?: number; genus?: { id: number; name: string; subname?: string } | null }[];
    tags?: { id: number; name: string; category: string }[];
    comments?: import('@/entities/plant/model/types').PlantComment[];
};

export type AdminRecipe = Pick<Recipe, 'id' | 'name' | 'additional' | 'image_url' | 'ingredients'> & {
    description: string | null;
    advice: string | null;
    recipe: string;
    healthy: string;
    plants?: { id: number; name: string }[];
    tags?: { id: number; name: string; category: string }[];
};
