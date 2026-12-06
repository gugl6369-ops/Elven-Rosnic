<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import type { Plant, PlantGenus, PlantTag } from '@/entities/plant/model/types';
import { deleteFavorite } from '@/shared/lib';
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

    router.post('/favorites', { plant_id: plant.id }, {
        preserveScroll: true,
        onSuccess: () => {
            plant.is_favorite = true;
            plant.favorites_count = (plant.favorites_count ?? 0) + 1;
        },
        onFinish: () => { savingFavorite.value = false; },
    });
};
</script>

<template>
    <article v-if="current" class="catalog-card">
        <img class="catalog-card__decoration" src="/image/card-decor.svg" alt="" aria-hidden="true" />

        <div v-if="adminMode" class="catalog-card__admin-actions">
            <button
                type="button"
                class="catalog-card__admin-edit"
                :aria-label="`Редактировать растение ${current.name}`"
                :title="`Редактировать ${current.name}`"
                @click="emit('edit', current)"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z" />
                </svg>
            </button>
            <button
                type="button"
                class="catalog-card__admin-delete"
                :aria-label="`Удалить растение ${current.name}`"
                :title="deletingPlantId === current.id ? 'Удаление…' : `Удалить ${current.name}`"
                :disabled="deletingPlantId === current.id"
                @click="emit('delete', current)"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 7h16M10 11v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3" />
                </svg>
            </button>
        </div>
        <button
            v-else
            type="button"
            class="catalog-card__favorite"
            :class="{ 'catalog-card__favorite--active': current.is_favorite }"
            :aria-label="current.is_favorite ? 'Убрать из избранного' : 'Добавить в избранное'"
            :aria-pressed="Boolean(current.is_favorite)"
            :disabled="savingFavorite"
            @click="toggleFavorite"
        >
            <img src="/image/card-like.svg" alt="" aria-hidden="true" />
            <span>{{ current.favorites_count ?? 0 }}</span>
        </button>

        <img class="catalog-card__location" src="/image/card-poi.svg" alt="" aria-hidden="true" />

        <button type="button" class="catalog-card__image" :aria-label="`Подробнее: ${current.name}`" @click="emit('open', current)">
            <img src="/image/plant-illustration.png" :alt="`Иллюстрация растения ${current.name}`" />
        </button>

        <section class="catalog-card__info" aria-label="Информация о растении">
            <div class="catalog-card__info-glass" aria-hidden="true" />
            <div class="catalog-card__info-content">
                <h2 :title="genusName">{{ genusName }}</h2>
                <p v-if="latinName" :title="latinName">{{ latinName }}</p>

                <div v-if="tags.length" class="catalog-card__tags" aria-label="Теги растения">
                    <button
                        v-for="tag in tags.slice(0, 6)"
                        :key="tag.id"
                        type="button"
                        :title="tag.name"
                        :aria-label="`Фильтровать растения по тегу ${tag.name}`"
                        @click="emit('tagSelect', tag)"
                    >
                        {{ tag.name }}
                    </button>
                </div>
                <div v-else class="catalog-card__tags catalog-card__tags--empty" aria-hidden="true" />
            </div>
        </section>

        <footer class="catalog-card__footer">
            <button type="button" class="catalog-card__step" :disabled="plants.length < 2" aria-label="Предыдущее растение" @click="step(-1)">
                <AppIcon name="chevron" class="rotate-180" />
            </button>
            <div class="catalog-card__plant-indicator">
                <button type="button" class="catalog-card__plant-name" @click="emit('open', current)">
                    {{ current.name }}
                </button>
                <span v-if="plants.length > 1" class="catalog-card__dots" aria-label="Растения этого рода">
                    <i v-for="plant in plants" :key="plant.id" :class="{ 'is-active': plant.id === current.id }" />
                </span>
            </div>
            <button type="button" class="catalog-card__step" :disabled="plants.length < 2" aria-label="Следующее растение" @click="step(1)">
                <AppIcon name="chevron" />
            </button>
        </footer>
    </article>
</template>
