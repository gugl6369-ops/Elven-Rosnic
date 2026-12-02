import { z } from 'zod'

const AVATAR_MAX_SIZE = 2 * 1024 * 1024; // 2048 КБ
const AVATAR_MIME = [
    'image/jpeg',
    'image/png',
    'image/jpg',
    'image/gif',
    'image/svg+xml',
] as const;
export const usernameValid = z
    .string().min(3, 'Минимум 3 символа')
    .regex(/^[a-zA-Z0-9_-]+$/, 'Недопустимые символы')
    .regex(/(?=.*[a-zA-Z])/, 'Имя не должно состоять только из спецсимволов')
    .max(30, 'Максимальное количество 30 символов');

export const emailValid = z
    .string().min(1, 'Email обязателен')
    .max(255, 'Максимальное количество 255 символов')
    .email('Некорректный email');

export const passwordValid = z
    .string().min(8, 'Минимум 8 символов')
    .max(25, 'Максимальное количество 25 символов')
    .regex(/(?=.*[0-9])/, 'Должна быть хотя бы одна цифра')
    .regex(/^.*[!#%*+\-\/=?_~.,@$].*$/, 'Пароль должен содержать минимум один спецсимвол')
    .regex(/(?=.*[a-z])/, 'Должна быть хотя бы одна строчная буква')
    .regex(/^[0-9a-zA-Z!#%*+\-\/=?_~.,@$]+$/, 'Недопустимые символы');

export const nameValid = z
    .string().max(255, 'Максимальное количество 255 символов')
    .nullable()
    .optional();


export const statusValid = z
    .string().max(32, 'Максимальное количество 32 символа')
    .nullable()
    .optional();

export const avatarValid = z
    .instanceof(File)
    .nullable()
    .optional()
    .refine(
        (file) => !file || AVATAR_MIME.includes(file.type as typeof AVATAR_MIME[number]),
        { message: 'Допустимые форматы: jpeg, png, jpg, gif, svg' },
    )
    .refine(
        (file) => !file || file.size <= AVATAR_MAX_SIZE,
        { message: 'Максимальный размер 2048 КБ' },
    );
