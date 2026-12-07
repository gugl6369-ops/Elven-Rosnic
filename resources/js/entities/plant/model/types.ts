export type PlantGenus = {
    id: number;
    name: string;
    subname: string;
};

export type Plant = {
    id: number;
    genus_id: number;
    name: string;
    image_url: string | null;
    gallery?: string[];
    genus?: PlantGenus | null;
    height?: number | string | null;
    watering_frequency?: string | null;
    sunlight?: string | null;
    temp_min?: number | string | null;
    temp_max?: number | string | null;
    collection?: string | null;
    drying?: string | null;
    description?: string | null;
    preparation?: string | null;
    storage?: string | null;
    readiness_check?: string | null;
    tags?: PlantTag[];
    comments?: PlantComment[];
    favorites_count?: number;
    is_favorite?: boolean;
    added_at?: string | null;
    recipes?: {
        id: number;
        name: string;
        additional: string | null;
        description?: string | null;
        image_url: string | null;
        favorites_count?: number;
        is_favorite?: boolean;
    }[];
};

export type PlantTag = {
    id: number;
    name: string;
    category: string;
};

export type PlantComment = {
    id: number;
    content: string;
    created_at: string;
    user: {
        id: number;
        name?: string | null;
        username?: string | null;
    };
    reaction_counts?: { like?: number; dislike?: number };
    user_reaction?: 'like' | 'dislike' | null;
};
