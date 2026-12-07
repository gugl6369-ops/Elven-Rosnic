import { z } from 'zod';
import { toTypedSchema } from '@vee-validate/zod';

const avatarTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'];
const socialHandle = (pattern: RegExp, error: string, max: number) => z.string().trim()
    .max(max, `Имя профиля не должно превышать ${max} символов.`)
    .refine((value) => !value || pattern.test(value), error);

const profileSchemaRaw = z.object({
    name: z.string().trim().min(1, 'Введите имя.').max(255, 'Имя не должно превышать 255 символов.'),
    username: z.string().trim()
        .min(3, 'Имя пользователя должно содержать не менее 3 символов.')
        .max(30, 'Имя пользователя не должно превышать 30 символов.')
        .regex(/^(?=.*[a-zA-Z])[a-zA-Z0-9_-]+$/, 'Имя пользователя может содержать латинские буквы, цифры, подчёркивания и дефисы.'),
    status: z.string().trim().max(32, 'Статус не должен превышать 32 символа.'),
    tiktok: socialHandle(/^[A-Za-z0-9._]{2,24}$/, 'Укажите имя профиля TikTok без символа @.', 24),
    vk: socialHandle(/^(?:id\d+|[A-Za-z][A-Za-z0-9_.]{1,})$/, 'Укажите ID или имя профиля ВКонтакте без ссылки.', 64),
    telegram: socialHandle(/^[A-Za-z0-9_]{5,32}$/, 'Укажите имя профиля Telegram без символа @.', 32),
    avatar: z.custom<File | null>((value) => value === null || (typeof File !== 'undefined' && value instanceof File))
        .refine((file) => !file || avatarTypes.includes(file.type), 'Аватар должен быть в формате JPEG, PNG, JPG, GIF или WebP.')
        .refine((file) => !file || file.size <= 2 * 1024 * 1024, 'Размер аватара не должен превышать 2 МБ.'),
});

export const profileSchema = toTypedSchema(profileSchemaRaw);
export type ProfileFormValues = z.infer<typeof profileSchemaRaw>;
