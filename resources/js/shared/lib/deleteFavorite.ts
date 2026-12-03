const xsrfToken = (): string => {
    const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]*)/);

    return match ? decodeURIComponent(match[1]) : '';
};

export const deleteFavorite = async (body: { plant_id?: number; recipe_id?: number }): Promise<boolean> => {
    const response = await fetch('/favorites', {
        method: 'DELETE',
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-XSRF-TOKEN': xsrfToken(),
        },
        body: JSON.stringify(body),
    });

    if (response.redirected) {
        const path = new URL(response.url).pathname;

        if (path === '/login') {
            window.location.assign('/login');

            return false;
        }

        return true;
    }

    if (response.status === 401) {
        window.location.assign('/login');

        return false;
    }

    return response.ok;
};
