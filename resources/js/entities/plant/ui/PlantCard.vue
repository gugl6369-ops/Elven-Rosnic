<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import type { Plant } from '@/entities/plant/model/types';
import { deleteFavorite } from '@/shared/lib';
import { AppIcon } from '@/shared/ui';

const props = withDefaults(defineProps<{
    plants: Plant[];
    variant?: 'history' | 'recommendation';
}>(), {
    variant: 'recommendation',
});

const emit = defineEmits<{
    favorite: [id: number];
    pin: [id: number];
    open: [plant: Plant];
}>();

const index = ref(0);

watch(() => props.plants.map((plant) => plant.id).join(','), () => {
    index.value = 0;
});

const current = computed(() => props.plants[index.value] ?? props.plants[0]);
const genusName = computed(() => current.value?.genus?.name || current.value?.name || '');
const subname = computed(() => current.value?.genus?.subname || '');
const favoritesCount = computed(() => current.value?.favorites_count ?? 0);

const facts = computed(() => {
    const plant = current.value;

    if (!plant) {
        return [];
    }

    const temperature = plant.temp_min != null && plant.temp_max != null
        ? `${plant.temp_min}–${plant.temp_max}°`
        : 'Температура';

    return [
        { name: 'water' as const, label: plant.watering_frequency || 'Полив' },
        { name: 'sun' as const, label: plant.sunlight || 'Свет' },
        { name: 'thermo' as const, label: temperature },
        { name: 'ruler' as const, label: plant.height != null ? `${plant.height} см` : 'Высота' },
        { name: 'leaf' as const, label: plant.collection || 'Сбор' },
        { name: 'swap' as const, label: plant.drying || 'Сушка' },
    ];
});

const step = (direction: number): void => {
    const count = props.plants.length;

    if (count < 2) {
        return;
    }

    index.value = (index.value + direction + count) % count;
};

const savingFavorite = ref(false);

const finishFavorite = (): void => {
    savingFavorite.value = false;
};

const addFavorite = (): void => {
    const plant = current.value;

    if (!plant || savingFavorite.value) {
        return;
    }

    savingFavorite.value = true;

    if (plant.is_favorite) {
        deleteFavorite({ plant_id: plant.id })
            .then((removed) => {
                if (!removed) {
                    return;
                }

                plant.is_favorite = false;
                plant.favorites_count = Math.max(0, (plant.favorites_count ?? 1) - 1);
                emit('favorite', plant.id);
            })
            .finally(finishFavorite);

        return;
    }

    router.post('/favorites', { plant_id: plant.id }, {
        preserveScroll: true,
        onFinish: finishFavorite,
    });
};
</script>

<template>
    <article
        v-if="current"
        class="plant-card group relative flex flex-col overflow-hidden rounded-[26px] border-2 border-[#1e5b50] bg-white text-[#16382f]"
        :class="variant === 'history' ? 'w-60 shrink-0' : 'w-full'"
    >
        <span class="plant-card__ribbon" aria-hidden="true"><AppIcon name="leaf" class="h-4 w-4" /></span>

        <button
            type="button"
            class="absolute top-4 left-3 z-10 flex flex-col items-center text-sm leading-none"
            :class="current.is_favorite ? 'text-[#1f6b45]' : 'text-[#16382f]'"
            :aria-label="`В избранное ${current.name}`"
            @click="addFavorite"
        >
            <AppIcon :name="current.is_favorite ? 'heart' : 'heartLine'" />
            <span class="mt-1 text-xs font-medium">{{ favoritesCount }}</span>
        </button>
        <button
            type="button"
            class="absolute top-3 right-3 z-10 grid h-8 w-8 place-items-center rounded-full bg-white/90 text-[#1e4d42] shadow-sm"
            :aria-label="`Добавить ${current.name} в коллекцию`"
            @click="$emit('pin', current.id)"
        >
            <AppIcon name="pin" class="h-4 w-4" />
        </button>
        <button type="button" class="plant-card__image" :aria-label="`Подробнее: ${current.name}`" @click="emit('open', current)">
            <img
                v-if="current.image_url"
                :src="current.image_url"
                :alt="current.name"
                class="h-full max-h-full object-contain transition-transform duration-500 group-hover:scale-105"
            />
            <AppIcon v-else name="leaf" class="h-20 w-20 text-[#7dae72]" />
            <span class="plant-card__image-hint">Открыть карточку <AppIcon name="chevron" /></span>
        </button>

        <div class="plant-card__body">
            <div class="flex items-end justify-between gap-2">
                <button type="button" class="min-w-0 text-left" @click="emit('open', current)">
                    <h3 class="truncate text-lg font-extrabold tracking-wide uppercase">{{ genusName }}</h3>
                    <p v-if="subname" class="truncate text-xs tracking-wide text-[#688078]">{{ subname }}</p>
                    <p class="mt-1 truncate text-sm font-medium">{{ current.name }}</p>
                </button>
                <div v-if="plants.length > 1" class="flex shrink-0 items-center gap-1">
                    <button type="button" class="plant-card__step" aria-label="Предыдущее растение" @click="step(-1)">
                        <AppIcon name="chevron" class="rotate-180" />
                    </button>
                    <button type="button" class="plant-card__step" aria-label="Следующее растение" @click="step(1)">
                        <AppIcon name="chevron" />
                    </button>
                </div>
            </div>
            <div class="mt-3 flex flex-wrap gap-1.5">
                <span v-for="fact in facts.slice(0, 3)" :key="fact.name" class="plant-card__fact" :title="fact.label">
                    <AppIcon :name="fact.name" class="h-3.5 w-3.5" /> {{ fact.label }}
                </span>
            </div>
        </div>
    </article>
</template>
