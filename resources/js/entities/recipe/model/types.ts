export type Recipe = {
    id: number;
    name: string;
    additional: string | null;
    image_url: string | null;
    favorites_count?: number;
    is_favorite?: boolean;
    added_at?: string | null;
};
