export interface AuthUser {
    id: number,
    username: string,
    name: string,
    email: string,
    avatar: string | null,
    is_admin: boolean,
    status: string | null,
}

export interface UserRegister{
    email: string,
    password: string,
    username: string,
    name?: string|null,
    status?: string|null,
    avatar?: string|null,
}


