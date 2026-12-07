<script setup lang="ts">
import { AppIcon } from '@/shared/ui';
import { prepareBackground } from '../lib/prepareBackground';

defineProps<{
    preview: string;
}>();

const emit = defineEmits<{ select: [file: File] }>();

const onFile = async (event: Event): Promise<void> => {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];

    if (!file) return;

    try {
        emit('select', await prepareBackground(file));
    } catch (error) {
        window.dispatchEvent(new CustomEvent('app:toast', {
            detail: { message: error instanceof Error ? error.message : 'Не удалось обработать фон.', type: 'error' },
        }));
    } finally {
        input.value = '';
    }
};
</script>

<template>
    <label
        class="flex h-14 w-fit cursor-pointer items-center gap-3 overflow-hidden rounded-full bg-white px-4 text-[#1c1c1c] shadow-md transition-colors hover:bg-[#f7faf8] active:bg-[#f2f2f2]"
    >
        <input class="sr-only" type="file" accept="image/jpeg,image/png,image/webp" @change="onFile" />
        <img :src="preview" alt="" class="h-10 w-16 shrink-0 rounded-full object-cover" />
        <AppIcon name="swap" class="shrink-0" />
        <span class="text-sm font-medium whitespace-nowrap">Выбрать фон поля</span>
    </label>
</template>
