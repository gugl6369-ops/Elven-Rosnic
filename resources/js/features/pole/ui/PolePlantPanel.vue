<script setup lang="ts">
import { AppIcon } from '@/shared/ui';
import type { PolePlant } from '@/features/pole/model/types';

withDefaults(defineProps<{
    plants: PolePlant[];
    limit?: number;
}>(), {
    limit: 8,
});

defineEmits<{
    add: [];
    remove: [id: number];
    save: [];
    clear: [];
}>();
</script>

<template>
    <div class="flex w-full flex-col gap-3 text-[#203f39]">
        <section class="rounded-[28px] border border-white/70 bg-white/55 p-4 shadow-sm backdrop-blur-md">
            <header class="mb-3 flex items-center gap-2 px-1 text-sm">
                <AppIcon name="leaf" class="text-[#3f8f38]" />
                <h2 class="font-medium">Растения на поле</h2>
                <span class="ml-auto text-[#78928a]">{{ plants.length }} / {{ limit }}</span>
            </header>
            <ul class="flex flex-col gap-2">
                <li
                    v-for="plant in plants"
                    :key="plant.id"
                    class="flex items-center gap-3 rounded-2xl bg-white/80 px-3 py-2.5"
                >
                    <img
                        v-if="plant.image_url"
                        :src="plant.image_url"
                        alt=""
                        class="h-8 w-8 rounded-full object-cover"
                    />
                    <span v-else class="flex h-8 w-8 items-center justify-center text-[#3f8f38]">
                        <AppIcon name="leaf" />
                    </span>
                    <span class="min-w-0 flex-1 truncate text-sm">{{ plant.name }}</span>
                    <span class="text-[#9aa8a3]" aria-hidden="true">
                        <AppIcon name="grip" />
                    </span>
                    <button
                        type="button"
                        class="text-[#6d7f79]"
                        :aria-label="`Убрать ${plant.name}`"
                        @click="$emit('remove', plant.id)"
                    >
                        <AppIcon name="trash" />
                    </button>
                </li>
            </ul>
            <button
                type="button"
                class="mt-3 flex w-full items-center justify-center gap-2 rounded-2xl bg-white/85 py-3 text-sm font-medium disabled:opacity-50"
                :disabled="plants.length >= limit"
                @click="$emit('add')"
            >
                <AppIcon name="plus" />
                Добавить растение
            </button>
        </section>
        <div class="flex items-center gap-2">
            <button
                type="button"
                class="flex flex-1 items-center justify-center gap-2 rounded-full bg-[#9be7b8] py-3 text-sm font-medium text-[#17352c] shadow-sm"
                @click="$emit('save')"
            >
                <AppIcon name="save" />
                Сохранить изменения
            </button>
            <button
                type="button"
                class="flex h-12 w-12 items-center justify-center rounded-full bg-white/85 text-[#203f39] shadow-sm"
                aria-label="Очистить поле"
                @click="$emit('clear')"
            >
                <AppIcon name="trash" />
            </button>
        </div>
    </div>
</template>
