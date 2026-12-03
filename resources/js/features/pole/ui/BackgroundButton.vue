<script setup lang="ts">
import { AppIcon } from '@/shared/ui';

defineProps<{
    preview: string;
}>();

const emit = defineEmits<{
    select: [url: string];
}>();

const onFile = (event: Event): void => {
    const file = (event.target as HTMLInputElement).files?.[0];

    if (!file) {
        return;
    }

    emit('select', URL.createObjectURL(file));
};
</script>

<template>
    <label
        class="group flex h-14 cursor-pointer items-center overflow-hidden rounded-full bg-white pr-4 pl-4 text-[#1c1c1c] shadow-md transition-all duration-200 hover:pr-5 active:bg-[#f2f2f2] active:shadow-sm"
    >
        <input class="sr-only" type="file" accept="image/*" @change="onFile" />
        <AppIcon name="swap" class="shrink-0" />
        <span
            class="flex max-w-0 items-center gap-3 overflow-hidden opacity-0 transition-all duration-200 group-hover:ml-3 group-hover:max-w-56 group-hover:opacity-100 group-active:max-w-56 group-active:opacity-100"
        >
            <img
                :src="preview"
                alt=""
                class="h-10 w-16 shrink-0 rounded-full object-cover"
            />
            <span class="text-base font-medium whitespace-nowrap">сменить фон</span>
        </span>
    </label>
</template>
