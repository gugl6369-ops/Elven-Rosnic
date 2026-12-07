<script setup lang="ts">
import { computed, ref } from 'vue';
import { PlantCard, openPlant, type Plant } from '@/entities/plant';
import { RecipeCard, openRecipe, type Recipe } from '@/entities/recipe';
import type { FavoritePageProps, FavoriteSort } from '@/widgets/favorite/model/types';
import CommentComposer from '@/features/comment/ui/CommentComposer.vue';

const props = defineProps<FavoritePageProps>();

const sort = ref<FavoriteSort>('desc');
const hiddenPlants = ref<number[]>([]);
const hiddenRecipes = ref<number[]>([]);
const activeRecipeForComment = ref<Recipe | null>(null);
const recipeComments = ref<Record<number, { id: number; content: string }[]>>({});

const hidePlant = (id: number): void => {
    hiddenPlants.value = [...hiddenPlants.value, id];
};

const hideRecipe = (id: number): void => {
    hiddenRecipes.value = [...hiddenRecipes.value, id];
};

const openRecipeComments = (recipeId: number): void => {
    activeRecipeForComment.value = props.recipe?.find((recipe) => recipe.id === recipeId) ?? null;
};

const addRecipeComment = (content: string): void => {
    const recipe = activeRecipeForComment.value;

    if (!recipe) {
        return;
    }

    recipeComments.value[recipe.id] = [
        { id: Date.now(), content },
        ...(recipeComments.value[recipe.id] ?? []),
    ];
};

type FavoriteEntry = {
    kind: 'plant' | 'recipe';
    id: number;
    title: string;
    addedAt: string | null;
    plant?: Plant;
    recipe?: Recipe;
};

const addedTime = (value: string | null): number => {
    if (!value) {
        return 0;
    }

    const time = Date.parse(value);

    return Number.isNaN(time) ? 0 : time;
};

const items = computed(() => {
    const plants: FavoriteEntry[] = (props.plant ?? [])
        .filter((plant) => !hiddenPlants.value.includes(plant.id))
        .map((plant) => ({
            kind: 'plant',
            id: plant.id,
            title: plant.genus?.name || plant.name,
            addedAt: plant.added_at ?? null,
            plant,
        }));

    const recipes: FavoriteEntry[] = (props.recipe ?? [])
        .filter((recipe) => !hiddenRecipes.value.includes(recipe.id))
        .map((recipe) => ({
            kind: 'recipe',
            id: recipe.id,
            title: recipe.name,
            addedAt: recipe.added_at ?? null,
            recipe,
        }));

    return [...plants, ...recipes].sort((left, right) => {
        const byDate = addedTime(left.addedAt) - addedTime(right.addedAt);

        if (byDate !== 0) {
            return sort.value === 'asc' ? byDate : -byDate;
        }

        return left.title.localeCompare(right.title, 'ru', { sensitivity: 'base' });
    });
});
</script>

<template>
    <div class="page-shell min-h-[calc(100dvh-4.5rem)] bg-white">
        <div class="page-container page-content-grid content-start gap-4 py-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h1 class="text-sm text-[#6d7c77]">Избранное</h1>
                <label class="flex items-center gap-2 text-sm text-[#6d7c77]">
                    <span>Сортировка</span>
                    <select
                        v-model="sort"
                        class="rounded-full border border-[#d7e3de] bg-white px-3 py-1.5 text-sm text-[#1e3f3a] focus:border-[#1e3f3a] focus:outline-none"
                    >
                        <option value="desc">Сначала новые</option>
                        <option value="asc">Сначала старые</option>
                    </select>
                </label>
            </div>

            <p v-if="items.length === 0" class="pt-4 text-sm text-[#6d7c77]">
                Пока ничего не добавлено
            </p>

            <div v-else class="grid grid-cols-2 gap-4 sm:grid-cols-3 xl:grid-cols-4">
                <template v-for="item in items" :key="`${item.kind}-${item.id}`">
                    <PlantCard
                        v-if="item.kind === 'plant' && item.plant"
                        :plants="[item.plant]"
                        @open="openPlant($event.id)"
                        @favorite="hidePlant"
                    />
                    <RecipeCard
                        v-else-if="item.recipe"
                        :recipe="item.recipe"
                        variant="favorite"
                        @open="openRecipe($event.id)"
                        @favorite="hideRecipe"
                        @comment="openRecipeComments"
                    />
                </template>
            </div>
        </div>

        <div
            v-if="activeRecipeForComment"
            class="fixed inset-0 z-[70] grid place-items-center bg-black/40 p-4"
            @click.self="activeRecipeForComment = null"
        >
            <section
                class="w-full max-w-xl rounded-3xl bg-white p-5 shadow-xl sm:p-7"
                role="dialog"
                aria-modal="true"
                :aria-label="`Комментарии к рецепту ${activeRecipeForComment.name}`"
            >
                <div class="flex items-center justify-between gap-4 pb-4">
                    <h2 class="text-lg font-semibold text-[#1e3f3a]">
                        Комментарии: {{ activeRecipeForComment.name }}
                    </h2>
                    <button
                        type="button"
                        class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#f1f5f2] text-[#1e3f3a]"
                        aria-label="Закрыть комментарии"
                        @click="activeRecipeForComment = null"
                    >
                        ×
                    </button>
                </div>

                <article
                    v-for="comment in recipeComments[activeRecipeForComment.id] ?? []"
                    :key="comment.id"
                    class="rounded-xl bg-[#f3f7f5] p-3 text-sm text-[#1e3f3a]"
                >
                    {{ comment.content }}
                </article>
                <p
                    v-if="(recipeComments[activeRecipeForComment.id] ?? []).length === 0"
                    class="pb-4 text-sm text-[#73827d]"
                >
                    Пока нет комментариев. Оставьте первый.
                </p>

                <CommentComposer
                    entity-type="recipe"
                    :entity-id="activeRecipeForComment.id"
                    @sent="addRecipeComment"
                />
            </section>
        </div>
    </div>
</template>
