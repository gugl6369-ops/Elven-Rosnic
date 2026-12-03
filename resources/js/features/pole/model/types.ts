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
    id: number;
    background: string | null;
    plants: PolePlant[];
};
