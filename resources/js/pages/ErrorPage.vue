<script setup lang="ts">
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const props = withDefaults(defineProps<{ status?: number }>(), { status: 404 });
const page = usePage();
const path = computed(() => page.url.split('?')[0] || '/');
const errors: Record<number, { title: string; message: string }> = {
    401: { title: 'Нужно войти в аккаунт', message: 'Войдите в аккаунт, чтобы открыть эту страницу.' },
    403: { title: 'Доступ запрещён', message: 'У вас нет прав, чтобы открыть эту страницу.' },
    404: { title: 'Страница не существует', message: `Проверьте, вы точно хотите перейти по адресу ${path.value}?` },
    419: { title: 'Страница устарела', message: 'Обновите страницу и попробуйте ещё раз.' },
    429: { title: 'Слишком много запросов', message: 'Подождите немного и повторите попытку.' },
    500: { title: 'Что-то пошло не так', message: 'На сервере произошла ошибка. Попробуйте позже.' },
    503: { title: 'Сервис временно недоступен', message: 'Попробуйте открыть страницу немного позже.' },
};
const error = computed(() => errors[props.status] ?? (props.status >= 500
    ? { title: 'Что-то пошло не так', message: 'На сервере произошла ошибка. Попробуйте позже.' }
    : { title: 'Не удалось выполнить запрос', message: 'Проверьте данные и попробуйте ещё раз.' }));
</script>

<template>
    <main class="grid min-h-screen place-items-center bg-[#f7f8f6] p-[clamp(16px,4.6vw,88px)]">
        <section class="grid min-h-[70vh] w-full max-w-[1740px] grid-cols-[minmax(0,.9fr)_minmax(0,1.1fr)] items-center gap-8 rounded-[26px] bg-[#205b52] px-[clamp(34px,4vw,76px)] py-[clamp(38px,4vw,76px)] text-white max-[700px]:min-h-[82vh] max-[700px]:grid-cols-1 max-[700px]:gap-2 max-[700px]:rounded-[20px] max-[700px]:px-6 max-[700px]:py-9">
            <div class="grid content-center">
                <span class="w-fit rounded-full bg-white px-5 py-1.5 text-[clamp(15px,1.5vw,22px)] font-semibold lowercase text-[#205b52]">ошибка</span>
                <h1 class="max-w-[620px] pt-[clamp(34px,4vw,76px)] text-[clamp(34px,4vw,68px)] font-normal leading-[1.15] tracking-[-.035em]">{{ error.title }}</h1>
                <p class="max-w-[630px] pt-7 text-[clamp(18px,2vw,34px)] leading-[1.2] text-white/95">{{ error.message }}</p>
                <a href="/" class="mt-16 inline-flex w-fit cursor-pointer items-center gap-4 rounded-full bg-white py-1 pl-5 pr-1 text-[clamp(17px,1.6vw,25px)] font-medium text-[#205b52] transition-transform hover:translate-x-1 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white max-[700px]:mt-9">
                    На главную
                    <span class="grid size-[68px] place-items-center rounded-full border-2 border-white bg-[#205b52] text-[42px] leading-none text-white max-[700px]:size-[54px] max-[700px]:text-[34px]" aria-hidden="true">→</span>
                </a>
            </div>
            <div class="text-center text-[clamp(150px,22vw,400px)] font-medium leading-none tracking-[-.085em] text-[#a5c1bc] max-[700px]:order-first max-[700px]:text-[clamp(125px,38vw,240px)]" aria-label="Код ошибки">{{ props.status }}</div>
        </section>
    </main>
</template>
