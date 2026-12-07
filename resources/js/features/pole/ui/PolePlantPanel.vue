<script setup lang="ts">
import { computed, ref } from 'vue';
import { AppIcon } from '@/shared/ui';
import type { FavoritePolePlant, PolePlant } from '../model/types';

const props = withDefaults(defineProps<{
    plants: PolePlant[];
    availablePlants: FavoritePolePlant[];
    limit?: number;
}>(), { limit: 8 });

const emit = defineEmits<{
    add: [id: number]; remove: [id: number]; save: []; cancel: []; clear: [];
}>();
const selectedId = ref('');
const canAdd = computed(() => props.plants.length < props.limit && props.availablePlants.length > 0 && selectedId.value !== '');
const addSelected = () => {
    if (!canAdd.value) return;
    emit('add', Number(selectedId.value));
    selectedId.value = '';
};
</script>

<template>
    <div class="flex w-full flex-col gap-3 text-[#203f39]">
        <section class="rounded-[28px] border border-white/70 bg-white/70 p-4 shadow-sm backdrop-blur-md">
            <header class="flex items-center justify-between gap-2 px-1 pb-3 text-sm">
                <AppIcon name="leaf" tone="bright" />
                <h2 class="font-medium">Растения на поле</h2>
                <span class="text-[#78928a]">{{ plants.length }} / {{ limit }}</span>
            </header>
            <ul class="flex max-h-56 flex-col gap-2 overflow-y-auto">
                <li v-for="plant in plants" :key="plant.id" class="flex items-center gap-3 rounded-2xl bg-white/85 px-3 py-2.5">
                    <img v-if="plant.image_url" :src="plant.image_url" alt="" class="h-8 w-8 rounded-full object-cover" />
                    <span v-else class="flex h-8 w-8 items-center justify-center text-[#3f8f38]"><AppIcon name="leaf" /></span>
                    <span class="min-w-0 flex-1 truncate text-sm">{{ plant.name }}</span>
                    <button
                        type="button"
                        class="cursor-pointer rounded-full p-1 text-[#6d7f79] hover:bg-red-50 hover:text-red-600"
                        :aria-label="`Убрать ${plant.name}`"
                        @click="emit('remove', plant.id)"
                    ><AppIcon name="trash" tone="muted" /></button>
                </li>
            </ul>
            <p v-if="!availablePlants.length" class="px-1 py-3 text-xs text-[#78928a]">Добавьте растения в избранное, чтобы разместить их здесь.</p>
            <div v-else class="mt-3 flex gap-2">
                <select v-model="selectedId" class="min-w-0 flex-1 rounded-xl border border-[#cad8d2] bg-white px-3 py-2 text-sm">
                    <option value="" disabled>Выберите избранное растение</option>
                    <option v-for="plant in availablePlants" :key="plant.id" :value="String(plant.id)">{{ plant.name }}</option>
                </select>
                <button
                    type="button"
                    class="flex cursor-pointer items-center justify-center rounded-xl bg-[#e6f3eb] px-3 text-[#203f39] disabled:cursor-not-allowed disabled:opacity-45"
                    :disabled="!canAdd"
                    aria-label="Добавить растение на поле"
                    @click="addSelected"
                ><AppIcon name="plus" /></button>
            </div>
        </section>
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" class="flex min-w-36 flex-1 cursor-pointer items-center justify-center gap-2 rounded-full bg-[#9be7b8] py-3 text-sm font-medium text-[#17352c] shadow-sm hover:bg-[#85dca6]" @click="emit('save')">
                <AppIcon name="save" /> Сохранить
            </button>
            <button type="button" class="cursor-pointer rounded-full bg-white/85 px-4 py-3 text-sm text-[#203f39] hover:bg-white" @click="emit('cancel')">Отмена</button>
            <button type="button" class="flex h-11 w-11 cursor-pointer items-center justify-center rounded-full bg-white/85 text-[#203f39] shadow-sm hover:text-red-600" aria-label="Очистить поле" @click="emit('clear')">
                <AppIcon name="trash" />
            </button>
        </div>
    </div>
</template>
