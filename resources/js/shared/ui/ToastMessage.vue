<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';

type FlashMessages = { success?: string | null; error?: string | null };
type ValidationErrors = Record<string, string | string[] | null | undefined>;
const page = usePage();
const flash = computed(() => (page.props as typeof page.props & { flash?: FlashMessages }).flash);
const errors = computed(() => (page.props as typeof page.props & { errors?: ValidationErrors }).errors ?? {});
const message = ref('');
const kind = ref<'success' | 'error'>('success');
let timer: ReturnType<typeof setTimeout> | undefined;

const show = (text: string, type: 'success' | 'error' = 'success'): void => {
    kind.value = type;
    message.value = text;
    if (timer) clearTimeout(timer);
    timer = setTimeout(dismiss, type === 'error' ? 7000 : 4000);
};

const onToast = (event: Event): void => {
    const detail = (event as CustomEvent<{ message?: string; type?: 'success' | 'error' }>).detail;
    if (detail?.message) show(detail.message, detail.type);
};

const dismiss = (): void => {
    message.value = '';
    if (timer) clearTimeout(timer);
};

watch(flash, (value) => {
    const text = value?.success || value?.error;
    if (!text) return;

    show(text, value?.error ? 'error' : 'success');
}, { immediate: true });

watch(errors, (value) => {
    const messages = [...new Set(Object.values(value).flatMap((error) =>
        Array.isArray(error) ? error : typeof error === 'string' ? [error] : [],
    ))];
    if (messages.length) show(messages.join('\n'), 'error');
}, { deep: true, immediate: true });

onMounted(() => window.addEventListener('app:toast', onToast));
onBeforeUnmount(() => {
    window.removeEventListener('app:toast', onToast);
    if (timer) clearTimeout(timer);
});
</script>

<template>
    <Transition enter-active-class="transition duration-200 ease-out" leave-active-class="transition duration-200 ease-in" enter-from-class="translate-y-[-8px] opacity-0" leave-to-class="translate-y-[-8px] opacity-0">
        <div v-if="message" class="fixed left-1/2 top-5 z-[100] grid w-[min(440px,calc(100vw-32px))] -translate-x-1/2 grid-cols-[30px_minmax(0,1fr)_28px] items-center gap-3 rounded-2xl border border-[#cce2d8] bg-white px-4 py-3.5 text-[#203f39] shadow-[0_12px_36px_#18352e24]" :class="kind === 'error' ? 'border-[#f0d0d0]' : ''" :role="kind === 'error' ? 'alert' : 'status'" aria-live="polite">
            <span class="grid size-[30px] shrink-0 place-items-center rounded-full bg-[#e2f2e9] font-bold text-[#176a49]" :class="kind === 'error' ? 'bg-[#fae7e7] text-[#b52f35]' : ''" aria-hidden="true">{{ kind === 'success' ? '✓' : '!' }}</span>
            <span class="min-w-0 whitespace-pre-line break-words text-sm leading-5">{{ message }}</span>
            <button type="button" class="grid size-7 shrink-0 cursor-pointer place-items-center rounded-full bg-transparent text-[22px] leading-none text-[#71827d] hover:bg-[#f1f5f3]" aria-label="Закрыть уведомление" @click="dismiss">×</button>
        </div>
    </Transition>
</template>
