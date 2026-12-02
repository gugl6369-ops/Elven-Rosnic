import {z} from "zod";
import {avatarValid, emailValid, nameValid, passwordValid, statusValid, usernameValid} from "@/shared/lib";
import {toTypedSchema} from "@vee-validate/zod";

const registerObject = z.object({
    email: emailValid,
    password: passwordValid,
    password_confirmation: z.string(),
    username: usernameValid,
    name: nameValid,
    status: statusValid,
    avatar: avatarValid,
    confirmPassword: z.string(),
});

const confirmPasswordMatch = {
    message: 'Пароли не совпадают',
    path: ['confirmPassword'],
};

export const registerSchemaRam = registerObject.refine(
    (data) => data.password === data.confirmPassword,
    confirmPasswordMatch,
);

const registerStep1SchemaRam = registerObject
    .pick({
        email: true,
        username: true,
        password: true,
        confirmPassword: true,
    })
    .extend({
        confirmPassword: z.string().min(1, 'Подтвердите пароль'),
    })
    .refine(
        (data) => data.password === data.confirmPassword,
        confirmPasswordMatch,
    );

export const registerSchema = toTypedSchema(registerStep1SchemaRam)
export type RegisterFormValues = z.infer<typeof registerSchemaRam>
