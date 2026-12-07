<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import type { Plant, PlantGenus, PlantTag } from '@/entities/plant/model/types';
import { addPlantFavorite } from '../api/plantApi';
import { deleteFavorite } from '@/features/favorite';
import { AppIcon } from '@/shared/ui';

const props = defineProps<{
    plants: Plant[];
    genus?: PlantGenus | null;
    tags?: PlantTag[];
    adminMode?: boolean;
    deletingPlantId?: number | null;
}>();

const emit = defineEmits<{
    open: [plant: Plant];
    edit: [plant: Plant];
    favorite: [id: number];
    tagSelect: [tag: PlantTag];
    delete: [plant: Plant];
}>();

const index = ref(0);
const savingFavorite = ref(false);

watch(() => props.plants.map(({ id }) => id).join(','), () => {
    index.value = 0;
});

const current = computed(() => props.plants[index.value] ?? props.plants[0] ?? null);
const genusName = computed(() => props.genus?.name || current.value?.genus?.name || current.value?.name || '');
const latinName = computed(() => props.genus?.subname || current.value?.genus?.subname || '');
const tags = computed(() => props.tags ?? current.value?.tags ?? []);

const step = (direction: number): void => {
    if (props.plants.length < 2) return;
    index.value = (index.value + direction + props.plants.length) % props.plants.length;
};

const toggleFavorite = (): void => {
    const plant = current.value;
    if (!plant || savingFavorite.value) return;

    savingFavorite.value = true;

    if (plant.is_favorite) {
        deleteFavorite({ plant_id: plant.id })
            .then((removed) => {
                if (!removed) return;
                plant.is_favorite = false;
                plant.favorites_count = Math.max(0, (plant.favorites_count ?? 1) - 1);
                emit('favorite', plant.id);
            })
            .finally(() => { savingFavorite.value = false; });
        return;
    }

    addPlantFavorite(plant.id, () => {
            plant.is_favorite = true;
            plant.favorites_count = (plant.favorites_count ?? 0) + 1;
        }, () => { savingFavorite.value = false; });
};
</script>

<template>
    <article v-if="current" class="group relative w-full min-w-0 aspect-[380/523] overflow-hidden rounded-[22px] border-2 border-[#20594f] bg-[#f8f8f8] bg-[url('/image/card-frame.svg')] bg-center bg-no-repeat bg-[length:100%_100%] text-[#1e3f3a] shadow-[0_12px_26px_rgb(24_68_57_/_10%)] transition-transform duration-200 hover:-translate-y-1">
        <button type="button" class="absolute inset-0 z-0 cursor-pointer rounded-[20px] focus-visible:outline-2 focus-visible:outline-[#20594f] focus-visible:outline-offset-[-5px]" :aria-label="`Открыть подробный просмотр: ${current.name}`" @click="emit('open', current)" />
        <img class="pointer-events-none absolute z-[5] top-[-1px] left-1/2 w-[88px] max-w-[31%] -translate-x-1/2" src="/image/card-decor.svg" alt="" aria-hidden="true" />

        <div v-if="adminMode" class="absolute z-[6] top-[3%] left-[3%] flex gap-1 p-[3px] rounded-xl bg-white/80">
            <button
                type="button"
                class="grid size-[34px] place-items-center rounded-[9px] text-[#1e3f3a] cursor-pointer hover:bg-white focus-visible:outline-2 focus-visible:outline-[#20594f] focus-visible:outline-offset-1"
                :aria-label="`Редактировать растение ${current.name}`"
                :title="`Редактировать ${current.name}`"
                @click="emit('edit', current)"
            >
                <AppIcon name="pencil" class="size-6" />
            </button>
            <button
                type="button"
                class="grid size-[34px] place-items-center rounded-[9px] text-[#b82f34] cursor-pointer hover:bg-white focus-visible:outline-2 focus-visible:outline-[#b82f34] focus-visible:outline-offset-1 disabled:cursor-wait disabled:opacity-[.55]"
                :aria-label="`Удалить растение ${current.name}`"
                :title="deletingPlantId === current.id ? 'Удаление…' : `Удалить ${current.name}`"
                :disabled="deletingPlantId === current.id"
                @click="emit('delete', current)"
            >
                <AppIcon name="trash" tone="red" class="size-6" />
            </button>
        </div>
        <button
            v-else
            type="button"
            class="absolute z-[6] top-[3%] left-[3%] flex min-w-[38px] flex-col items-center justify-center px-[3px] py-1 rounded-xl text-[#1e3f3a] leading-none hover:bg-white/75 focus-visible:outline-2 focus-visible:outline-[#20594f] focus-visible:outline-offset-2 disabled:cursor-wait disabled:opacity-[.55]"
            :aria-label="current.is_favorite ? 'Убрать из избранного' : 'Добавить в избранное'"
            :aria-pressed="Boolean(current.is_favorite)"
            :disabled="savingFavorite"
            @click="toggleFavorite"
        >
            <img v-if="current.is_favorite" class="w-7 h-[26px] object-contain" src="/image/card-like-filled.svg" alt="" aria-hidden="true" />
            <img v-else class="w-7 h-[26px]" src="/image/card-like.svg" alt="" aria-hidden="true" />
            <span class="pt-0.5 text-[11px]" :class="current.is_favorite && 'text-[#d32f2f]'">{{ current.favorites_count ?? 0 }}</span>
        </button>



        <button type="button" class="absolute z-[1] inset-[8%_3%_29%] grid w-[94%] place-items-center rounded-[18px] bg-transparent focus-visible:outline-2 focus-visible:outline-[#20594f] focus-visible:outline-offset-[-4px]" :aria-label="`Подробнее: ${current.name}`" @click="emit('open', current)">
            <img v-if="current.image_url" class="w-full h-full object-contain" :src="current.image_url" :alt="`Иллюстрация растения ${current.name}`" />
            <AppIcon v-else name="leaf" tone="green" class="size-[58px] text-[#729b6b]" />
        </button>

        <section class="pointer-events-none absolute z-[3] right-0 bottom-[0px] left-0 h-[35%] overflow-hidden px-[10px] pt-[10px] pb-2" aria-label="Информация о растении">
            <div class="absolute inset-0 bg-[linear-gradient(180deg,rgb(248_248_248_/_48%),rgb(248_248_248_/_82%)_28%,rgb(248_248_248_/_94%))] backdrop-blur-[7px]" aria-hidden="true" />
            <div class="relative z-[1] grid h-full min-w-0 grid-rows-[auto_auto_minmax(0,1fr)] content-stretch">
                <h2 class="max-w-full overflow-hidden text-[#1e3f3a] font-[var(--title-font)] text-[clamp(14px,1.35vw,24px)] font-black leading-[1.05] tracking-[-.04em] text-ellipsis uppercase whitespace-nowrap" :title="genusName">{{ genusName }}</h2>
                <p v-if="latinName" class="max-w-full overflow-hidden pt-[3px] text-[#355b52] font-mono text-[clamp(9px,.8vw,13px)] leading-[1.2] text-ellipsis whitespace-nowrap" :title="latinName">{{ latinName }}</p>
            </div>
        </section>

        <footer class="pointer-events-none absolute z-[6] right-0 bottom-0 left-0 grid h-[52px] grid-cols-[46px_minmax(0,1fr)_46px] items-stretch bg-white/[.96]">
            <button type="button" class="pointer-events-auto grid place-items-center text-[#17473d] bg-[#dce5e1] hover:enabled:bg-[#cbd9d3] focus-visible:outline-2 focus-visible:outline-[#20594f] focus-visible:outline-offset-[-3px] disabled:cursor-not-allowed disabled:opacity-40" :disabled="plants.length < 2" aria-label="Предыдущее растение" @click="step(-1)">
                <AppIcon name="chevron" class="size-6 rotate-180 stroke-[3]" />
            </button>
            <div class="flex min-w-0 flex-col items-center justify-center gap-[5px] p-1 bg-white/[.76]">
                <button type="button" class="pointer-events-auto max-w-full overflow-hidden text-[#173e36] font-[var(--title-font)] text-[clamp(10px,.9vw,15px)] font-black text-ellipsis whitespace-nowrap focus-visible:outline-2 focus-visible:outline-[#20594f] focus-visible:outline-offset-2" @click="emit('open', current)">
                    {{ current.name }}
                </button>
                <span v-if="plants.length > 1" class="flex max-w-full gap-[3px] overflow-hidden" aria-label="Растения этого рода">
                    <i v-for="(plant, plantIndex) in plants" :key="plant.id" class="h-[5px] shrink-0 rounded-full transition-all" :class="plantIndex === index ? 'w-[18px] bg-[#1e5c50]' : 'w-[13px] bg-[#c3cbc8]'" />
                </span>
            </div>
            <button type="button" class="pointer-events-auto grid place-items-center text-[#17473d] bg-[#dce5e1] hover:enabled:bg-[#cbd9d3] focus-visible:outline-2 focus-visible:outline-[#20594f] focus-visible:outline-offset-[-3px] disabled:cursor-not-allowed disabled:opacity-40" :disabled="plants.length < 2" aria-label="Следующее растение" @click="step(1)">
                <AppIcon name="chevron" class="size-6 stroke-[3]" />
            </button>
        </footer>
    </article>
</template>
