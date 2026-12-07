<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { PlantCard, openPlant, type Plant, type PlantTag } from '@/entities/plant';
import { RecipeCard, openRecipe, type Recipe } from '@/entities/recipe';
import { filterCatalog } from '@/features/catalog';

const props = defineProps<{ tags?: PlantTag[] }>();
const page = usePage();
const pageProps = computed(() => page.props as Record<string, unknown>);
const selectedTagId = computed(() => Number(pageProps.value.selectedTagId) || null);
const recipes = computed(() => Array.isArray(pageProps.value.recipe) ? pageProps.value.recipe as Recipe[] : []);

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
const categoryOrder = ['эффекты', 'противопоказания', 'возможные применения'];
const tagGroups = computed(() => {
    const groups = new Map<string, PlantTag[]>();
    for (const tag of availableTags.value) {
        const category = tag.category?.trim().toLocaleLowerCase('ru') || 'другое';
        groups.set(category, [...(groups.get(category) ?? []), tag]);
    }

    return [...categoryOrder, ...groups.keys()].filter((category, index, list) =>
        groups.has(category) && list.indexOf(category) === index,
    ).map((category) => ({
        category,
        title: category[0].toLocaleUpperCase('ru') + category.slice(1),
        tags: groups.get(category) ?? [],
    }));
});

const filterByTag = (tagId: number | null): void => {
    filterCatalog(tagId, typeof pageProps.value.search === 'string' ? pageProps.value.search : '');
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

const viewPlant = (plant: Plant): void => openPlant(plant.id);
</script>

<template>
    <main class="grid grid-cols-[minmax(0,1fr)] justify-items-center min-h-[calc(100dvh-4.5rem)] px-[clamp(16px,4.5vw,88px)] pt-7 pb-16 text-[#1d443d] bg-white">
        <div class="w-full max-w-7xl">
            <section class="grid min-h-[120px] gap-3 px-5 py-[17px] rounded-[20px] bg-[#f3f6f5]" aria-label="Теги каталога">
                <div class="flex items-center justify-between gap-3">
                    <h1 class="text-[19px] font-medium tracking-[.02em]">Теги растений</h1>
                    <span v-if="availableTags.length" class="grid min-w-[30px] h-[30px] place-items-center rounded-full text-xs bg-[#e2ebe7]">{{ availableTags.length }}</span>
                </div>
                <div v-if="availableTags.length" class="grid gap-4">
                    <section v-for="group in tagGroups" :key="group.category" class="grid gap-2">
                        <h2 class="text-[12px] font-semibold tracking-[.08em] text-[#71827d] uppercase">{{ group.title }}</h2>
                        <div class="flex flex-wrap gap-[9px]">
                            <button
                                v-for="tag in group.tags"
                                :key="tag.id"
                                type="button"
                                class="inline-flex min-h-[38px] cursor-pointer items-center rounded-full border-[1.5px] border-[#28675b] px-4 text-[13px] text-[#20594f] transition-colors duration-[180ms] hover:bg-[#205e52] hover:text-white"
                                :class="selectedTagId === tag.id && 'bg-[#205e52] text-white'"
                                :aria-pressed="selectedTagId === tag.id"
                                @click="filterByTag(selectedTagId === tag.id ? null : tag.id)"
                            >{{ tag.name }}</button>
                        </div>
                    </section>
                    <button
                        v-if="selectedTagId"
                        type="button"
                        class="w-fit cursor-pointer text-[12px] text-[#71827d] underline underline-offset-2 hover:text-[#205e52]"
                        @click="filterByTag(null)"
                    >Сбросить фильтр</button>
                </div>
                <p v-else class="text-[#788982] text-[13px]">У растений пока нет тегов.</p>
            </section>

            <section class="pt-[clamp(32px,4vw,70px)]" aria-label="Растения каталога">
                <div v-if="genusGroups.length" class="grid grid-cols-5 gap-y-[30px] gap-x-[clamp(16px,2.5vw,48px)]">
                    <PlantCard
                        v-for="group in genusGroups"
                        :key="group.genusId"
                        :genus="group.plants[0]?.genus"
                        :plants="group.plants"
                        @open="viewPlant"
                        @tag-select="filterByTag($event.id)"
                    />
                </div>
                <div v-else class="px-5 py-[52px] rounded-[20px] text-center text-[#5e716b] bg-[#f3f6f5]">
                    <h2 class="text-[#1d443d] text-[19px] font-semibold">Растений не найдено</h2>
                    <p class="pt-2 text-[13px]">Попробуйте изменить запрос.</p>
                </div>
            </section>

            <section v-if="recipes.length" class="pt-12" aria-label="Рецепты каталога">
                <h2 class="pb-5 text-[22px] font-semibold">Рецепты</h2>
                <div class="grid grid-cols-5 gap-[clamp(16px,2.5vw,32px)] max-[1100px]:grid-cols-3 max-[700px]:grid-cols-2">
                    <RecipeCard v-for="recipe in recipes" :key="recipe.id" :recipe="recipe" @open="openRecipe($event.id)" />
                </div>
            </section>
        </div>
    </main>
</template>
