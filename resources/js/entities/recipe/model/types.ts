export type Recipe = {
    id: number;
    name: string;
    additional: string | null;
    image_url: string | null;
    favorites_count?: number;
    is_favorite?: boolean;
    added_at?: string | null;
};

export type AdminRecipe = Pick<Recipe, 'id' | 'name' | 'additional'> & {
    description: string | null;
    advice: string | null;
    recipe: string;
    healthy: string;
    plants?: { id: number; name: string }[];
};
