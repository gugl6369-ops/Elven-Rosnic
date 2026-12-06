<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { computed, nextTick, onMounted, onUnmounted, ref, useTemplateRef, watch } from 'vue';
import { PlantCard, type Plant } from '@/entities/plant';
import { Stories } from '@/entities/story';
import { AppIcon } from '@/shared/ui';
import type { HomePageProps } from '@/widgets/home/model/types';

const props = defineProps<HomePageProps>();

const historyRow = useTemplateRef<HTMLElement>('historyRow');
const plantMore = useTemplateRef<HTMLElement>('plantMore');
const history = computed(() => props.plant?.history ?? []);
const loadedPlants = ref<Plant[]>([]);
const currentPage = ref(1);
const lastPage = ref(1);
const loading = ref(false);
const openedPage = Number(new URLSearchParams(window.location.search).get('page') ?? '1');

watch(() => props.plant?.recommendations, (page) => {
    if (!page) {
        return;
    }

    if (openedPage > 1 && page.current_page > 1 && loadedPlants.value.length === 0) {
        return;
    }

    currentPage.value = page.current_page;
    lastPage.value = page.last_page;

    if (page.current_page <= 1) {
        loadedPlants.value = [...page.data];
        return;
    }

    const known = new Set(loadedPlants.value.map((plant) => plant.id));
    loadedPlants.value = [
        ...loadedPlants.value,
        ...page.data.filter((plant) => !known.has(plant.id)),
    ];
}, { immediate: true });

const genusGroups = (list: Plant[], source: Plant[]): Plant[][] => {
    const byGenus = new Map<number, Plant[]>();

    for (const plant of source) {
        const group = byGenus.get(plant.genus_id) ?? [];
        group.push(plant);
        byGenus.set(plant.genus_id, group);
    }

    const seen = new Set<number>();
    const groups: Plant[][] = [];

    for (const plant of list) {
        if (seen.has(plant.genus_id)) {
            continue;
        }

        seen.add(plant.genus_id);
        groups.push(byGenus.get(plant.genus_id) ?? [plant]);
    }

    return groups;
};

const catalog = computed(() => {
    const plants = new Map<number, Plant>();

    for (const plant of [...loadedPlants.value, ...history.value]) {
        plants.set(plant.id, plant);
    }

    return [...plants.values()];
});

const historyGroups = computed(() => genusGroups(history.value, catalog.value));
const recommendationGroups = computed(() => genusGroups(loadedPlants.value, catalog.value));

const showNextHistory = (): void => {
    historyRow.value?.scrollBy({ left: 168, behavior: 'smooth' });
};

const openPlant = (plant: Plant): void => {
    router.visit(`/plant/${plant.id}`);
};

const filterByTag = (tagId: number): void => {
    router.get('/catalog', { tag: tagId });
};

const loadMorePlants = (): void => {
    if (loading.value || currentPage.value >= lastPage.value) {
        return;
    }

    loading.value = true;
    router.get('/', { page: currentPage.value + 1 }, {
        preserveScroll: true,
        preserveState: true,
        preserveUrl: true,
        only: ['plant'],
        onFinish: () => {
            loading.value = false;
            nextTick(() => {
                const node = plantMore.value;

                if (!node) {
                    return;
                }

                if (node.getBoundingClientRect().top <= window.innerHeight) {
                    loadMorePlants();
                }
            });
        },
    });
};

let plantObserver: IntersectionObserver | undefined;

onMounted(() => {
    if (openedPage > 1) {
        router.get('/', {}, {
            replace: true,
            preserveState: false,
            preserveScroll: false,
        });
    }

    plantObserver = new IntersectionObserver((entries) => {
        if (entries.some((entry) => entry.isIntersecting)) {
            loadMorePlants();
        }
    });

    if (plantMore.value) {
        plantObserver.observe(plantMore.value);
    }
});

onUnmounted(() => {
    plantObserver?.disconnect();
});
</script>

<template>
    <div class="min-h-[calc(100dvh-4.5rem)] bg-[#f7f8f6]">
        <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6">
            <Stories :story="story" />

            <section class="mt-8">
                <div class="flex items-center gap-3">
                    <h2 class="text-sm text-[#6d7c77]">История просмотров</h2>
                    <button
                        type="button"
                        class="text-[#6d7c77]"
                        aria-label="Дальше"
                        @click="showNextHistory"
                    >
                        <AppIcon name="chevron" />
                    </button>
                </div>
                <div ref="historyRow" class="home-history-row mt-4 flex gap-4 overflow-x-auto pb-2">
                    <PlantCard
                        v-for="group in historyGroups"
                        :key="group[0].genus_id"
                        :genus="group[0].genus"
                        :plants="group"
                        @open="openPlant"
                        @tag-select="filterByTag($event.id)"
                    />
                </div>
            </section>

            <section class="mt-8">
                <div class="mb-4 flex items-end justify-between">
                    <div><p class="plant-detail-eyebrow">Найдите своё растение</p><h2 class="text-2xl font-semibold text-[#1e3f3a]">Рекомендации</h2></div>
                    <span class="hidden text-sm text-[#72827d] sm:block">{{ loadedPlants.length }} растений в подборке</span>
                </div>
                <div class="home-recommendation-grid">
                    <PlantCard
                        v-for="group in recommendationGroups"
                        :key="group[0].genus_id"
                        :genus="group[0].genus"
                        :plants="group"
                        @open="openPlant"
                        @tag-select="filterByTag($event.id)"
                    />
                </div>
                <div v-if="currentPage < lastPage" ref="plantMore" class="h-8" />
            </section>
        </div>
    </div>
</template>
