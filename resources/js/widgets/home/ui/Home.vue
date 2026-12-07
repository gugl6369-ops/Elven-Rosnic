<script setup lang="ts">
import { computed, nextTick, onMounted, onUnmounted, ref, useTemplateRef, watch } from 'vue';
import { PlantCard, openPlant as navigateToPlant, type Plant } from '@/entities/plant';
import { openRecipe } from '@/entities/recipe';
import { Stories } from '@/entities/story';
import { AppIcon } from '@/shared/ui';
import { filterCatalog } from '@/features/catalog';
import { loadHomePage, resetHomePage } from '@/widgets/home/api/homeApi';
import type { HomeFavorite, HomePageProps } from '@/widgets/home/model/types';

const props = defineProps<HomePageProps>();

const plantMore = useTemplateRef<HTMLElement>('plantMore');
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

const recommendationGroups = computed(() => genusGroups(loadedPlants.value, loadedPlants.value));

const openPlant = (plant: Plant): void => {
    navigateToPlant(plant.id);
};

const openRandomPlant = (): void => {
    if (props.random?.plant) navigateToPlant(props.random.plant.id);
};

const filterByTag = (tagId: number): void => {
    filterCatalog(tagId);
};

const openFavorite = (favorite: HomeFavorite): void => favorite.type === 'plant'
    ? navigateToPlant(favorite.id)
    : openRecipe(favorite.id);

const loadMorePlants = (): void => {
    if (loading.value || currentPage.value >= lastPage.value) {
        return;
    }

    loading.value = true;
    loadHomePage(currentPage.value + 1, () => {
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
    });
};

let plantObserver: IntersectionObserver | undefined;

onMounted(() => {
    if (openedPage > 1) {
        resetHomePage();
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
    <div class="page-shell min-h-[calc(100dvh-4.5rem)] bg-[#f7f8f6]">
        <div class="page-container page-content-grid content-start gap-8 py-6">
            <Stories :story="props.story" />

            <section class="grid min-w-0 gap-5 lg:grid-cols-[minmax(0,1.08fr)_minmax(300px,.92fr)]">
                <div class="min-w-0 rounded-[25px] border border-[#e6ece8] bg-white p-5 shadow-[0_8px_26px_rgb(29_64_57_/_3%)] max-[600px]:p-4">
                    <header class="flex items-end justify-between gap-3 pb-4">
                        <div><p class="text-[10px] font-bold uppercase tracking-[.14em] text-[#8a9892]">Сохранили недавно</p><h2 class="pt-1 text-xl font-semibold text-[#1e3f3a]">Избранное</h2></div>
                        <a href="/favorites" class="shrink-0 text-xs text-[#397164] hover:underline">Всё избранное</a>
                    </header>
                    <div v-if="props.recentFavorites?.length" class="grid grid-cols-3 gap-3 max-[600px]:grid-cols-1">
                        <button v-for="favorite in props.recentFavorites" :key="`${favorite.type}-${favorite.id}`" type="button" class="group relative aspect-square min-w-0 cursor-pointer overflow-hidden rounded-[19px] bg-[#e8eee9] text-left transition-transform hover:-translate-y-0.5" :aria-label="`Открыть ${favorite.type === 'plant' ? 'растение' : 'рецепт'} ${favorite.name}`" @click="openFavorite(favorite)">
                            <img v-if="favorite.image_url" :src="favorite.image_url" :alt="favorite.name" class="absolute inset-0 size-full object-cover transition-transform duration-300 group-hover:scale-[1.03]" :class="favorite.type === 'plant' ? 'object-contain p-2 bg-[#f3f7f2]' : 'object-cover'">
                            <div v-else class="absolute inset-0 grid place-items-center text-[#739c6c] bg-[#f3f7f2]"><AppIcon name="leaf" tone="green" class="size-12" /></div>
                            <div class="absolute inset-0 bg-gradient-to-t from-[#102f29]/90 via-transparent to-black/5" />
                            <span class="absolute top-2.5 left-2.5 rounded-full bg-white/90 px-2 py-1 text-[9px] font-semibold uppercase tracking-wider text-[#315d50]">{{ favorite.type === 'plant' ? 'Растение' : 'Рецепт' }}</span>
                            <span class="absolute right-3 bottom-3 left-3 min-w-0 text-white"><strong class="block overflow-hidden text-ellipsis whitespace-nowrap text-sm">{{ favorite.name }}</strong><small v-if="favorite.subtitle" class="block overflow-hidden pt-0.5 text-ellipsis whitespace-nowrap text-[10px] text-white/75">{{ favorite.subtitle }}</small></span>
                        </button>
                    </div>
                    <p v-else class="grid min-h-[180px] place-items-center rounded-2xl border border-dashed border-[#dfe7e3] p-5 text-center text-sm text-[#788780]">В избранном пока пусто.</p>
                </div>

                <div class="min-w-0 rounded-[25px] border border-[#e6ece8] bg-white p-5 shadow-[0_8px_26px_rgb(29_64_57_/_3%)] max-[600px]:p-4">
                    <header class="pb-4"><p class="text-[10px] font-bold uppercase tracking-[.14em] text-[#8a9892]">Случайная подборка</p><h2 class="pt-1 text-xl font-semibold text-[#1e3f3a]">Для вас</h2></header>
                    <div class="grid min-w-0 grid-cols-2 gap-3">
                        <button v-if="props.random?.plant" type="button" class="group relative aspect-square min-w-0 cursor-pointer overflow-hidden rounded-[18px] bg-[#edf3ec] text-left" :aria-label="`Открыть растение ${props.random.plant.name}`" @click="openRandomPlant">
                            <img v-if="props.random.plant.image_url" :src="props.random.plant.image_url" :alt="props.random.plant.name" class="absolute inset-0 size-full object-contain p-2 transition-transform duration-300 group-hover:scale-[1.04]" />
                            <div v-else class="absolute inset-0 grid place-items-center text-[#739c6c]"><AppIcon name="leaf" tone="green" class="size-10" /></div>
                            <div class="absolute inset-0 bg-gradient-to-t from-[#102f29]/85 via-transparent to-transparent" />
                            <span class="absolute top-2 left-2 rounded-full bg-white/90 px-2 py-1 text-[9px] font-semibold uppercase tracking-wider text-[#315d50]">Растение</span>
                            <strong class="absolute right-2 bottom-2 left-2 overflow-hidden text-ellipsis whitespace-nowrap text-xs text-white">{{ props.random.plant.name }}</strong>
                        </button>
                        <div v-else class="grid aspect-square min-w-0 place-items-center rounded-[18px] bg-[#f2f5f3] p-3 text-center text-xs text-[#788780]">Растений пока нет</div>

                        <button v-if="props.random?.recipe" type="button" class="group relative aspect-square min-w-0 cursor-pointer overflow-hidden rounded-[18px] bg-[#f0e9dc] text-left" :aria-label="`Открыть рецепт ${props.random.recipe.name}`" @click="openRecipe(props.random.recipe.id)">
                            <img v-if="props.random.recipe.image_url" :src="props.random.recipe.image_url" :alt="props.random.recipe.name" class="absolute inset-0 size-full object-cover transition-transform duration-300 group-hover:scale-[1.04]" />
                            <div v-else class="absolute inset-0 grid place-items-center text-[#a96819]"><AppIcon name="leaf" tone="green" class="size-10" /></div>
                            <div class="absolute inset-0 bg-gradient-to-t from-[#36291c]/90 via-transparent to-transparent" />
                            <span class="absolute top-2 left-2 rounded-full bg-white/90 px-2 py-1 text-[9px] font-semibold uppercase tracking-wider text-[#8c5b1c]">Рецепт</span>
                            <strong class="absolute right-2 bottom-2 left-2 overflow-hidden text-ellipsis whitespace-nowrap text-xs text-white">{{ props.random.recipe.name }}</strong>
                        </button>
                        <div v-else class="grid aspect-square min-w-0 place-items-center rounded-[18px] bg-[#f5f1ea] p-3 text-center text-xs text-[#8c806f]">Рецептов пока нет</div>
                    </div>
                </div>
            </section>

            <section class="grid gap-4">
                <div class="flex items-end justify-between">
                    <div><p class="text-[#8a9892] text-[11px] font-bold tracking-[.14em] uppercase">Найдите своё растение</p><h2 class="text-2xl font-semibold text-[#1e3f3a]">Рекомендации</h2></div>
                    <span class="hidden text-sm text-[#72827d] sm:block">{{ recommendationGroups.length }} карточек в подборке</span>
                </div>
                <div class="grid grid-cols-5 gap-x-[22px] gap-y-7 max-[1100px]:grid-cols-4 max-[850px]:grid-cols-3 max-[620px]:grid-cols-2 max-[380px]:grid-cols-1">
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
