export type PolePlant = {
    id: number;
    name: string;
    image_url: string | null;
    x: number | string;
    y: number | string;
    size: number | string;
    rotate: number | string;
};

export type Pole = {
    id: number | null;
    background: string | null;
    plants: PolePlant[];
};

export type FavoritePolePlant = Pick<PolePlant, 'id' | 'name' | 'image_url'>;
