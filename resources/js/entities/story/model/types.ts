export type Story = {
    id: number;
    author_id: number;
    media_url: string;
    media_type: string;
    caption: string | null;
    link_url: string | null;
    active_from: string;
    active_until: string;
    is_active: boolean;
    created_at: string;
};
