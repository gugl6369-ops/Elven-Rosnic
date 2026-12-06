<script setup lang="ts">
import { router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { PlantCard, type Plant, type PlantTag } from '@/entities/plant';

const props = defineProps<{ tags?: PlantTag[] }>();
const page = usePage();
const pageProps = computed(() => page.props as Record<string, unknown>);
const selectedTagId = computed(() => Number(pageProps.value.selectedTagId) || null);

const isPlant = (value: unknown): value is Plant =>
    typeof value === 'object' && value !== null && 'id' in value && 'genus_id' in value && 'name' in value;

const plants = computed<Plant[]>(() => {
    const readPlants = (value: unknown): Plant[] => {
        if (Array.isArray(value)) return value.filter(isPlant);
        if (typeof value === 'object' && value !== null && 'data' in value && Array.isArray(value.data)) {
            return value.data.filter(isPlant);
        }

        return isPlant(value) ? [value] : [];
    };

    const sources = [
        pageProps.value.catalog,
        pageProps.value.plants,
        pageProps.value.data,
        pageProps.value.plant,
        pageProps.value['0'],
    ];
    const fromNamedProps = sources.flatMap(readPlants);
    const fromNumericProps = Object.entries(pageProps.value)
        .filter(([key]) => /^\d+$/.test(key))
        .flatMap(([, value]) => readPlants(value));
    const byId = new Map<number, Plant>();

    for (const plant of [...fromNamedProps, ...fromNumericProps]) {
        byId.set(plant.id, plant);
    }

    return [...byId.values()];
});

const availableTags = computed(() => props.tags ?? []);

const filterByTag = (tagId: number | null): void => {
    const search = typeof pageProps.value.search === 'string' ? pageProps.value.search : '';

    router.get('/catalog', {
        search: search || undefined,
        tag: tagId ?? undefined,
    }, {
        preserveScroll: true,
    });
};

const genusGroups = computed(() => {
    const groups = new Map<number, Plant[]>();

    for (const plant of plants.value) {
        const group = groups.get(plant.genus_id) ?? [];
        group.push(plant);
        groups.set(plant.genus_id, group);
    }

    return [...groups.entries()].map(([genusId, items]) => ({ genusId, plants: items }));
});

const openPlant = (plant: Plant): void => {
    router.visit(`/plant/${plant.id}`);
};
</script>

<template>
    <main class="catalog-page">
        <div class="catalog-page__inner">
            <section class="catalog-tags" aria-label="Теги каталога">
                <div class="catalog-tags__heading">
                    <h1>Теги растений</h1>
                    <span v-if="availableTags.length">{{ availableTags.length }}</span>
                </div>
                <div v-if="availableTags.length" class="catalog-tags__list">
                    <button
                        v-for="tag in availableTags"
                        :key="tag.id"
                        type="button"
                        :class="{ 'catalog-tags__item--active': selectedTagId === tag.id }"
                        :aria-pressed="selectedTagId === tag.id"
                        @click="filterByTag(selectedTagId === tag.id ? null : tag.id)"
                    >
                        {{ tag.name }}
                    </button>
                </div>
                <p v-else class="catalog-tags__empty">У растений пока нет тегов.</p>
            </section>

            <section class="catalog-results" aria-label="Растения каталога">
                <div v-if="genusGroups.length" class="catalog-grid">
                    <PlantCard
                        v-for="group in genusGroups"
                        :key="group.genusId"
                        :genus="group.plants[0]?.genus"
                        :plants="group.plants"
                        @open="openPlant"
                        @tag-select="filterByTag($event.id)"
                    />
                </div>
                <div v-else class="catalog-empty">
                    <h2>Растений не найдено</h2>
                    <p>Попробуйте изменить запрос.</p>
                </div>
            </section>
        </div>
    </main>
</template>
