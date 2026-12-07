<script setup lang="ts">
import { computed, ref } from 'vue';
import type { Recipe } from '@/entities/recipe/model/types';
import { addRecipeFavorite } from '../api/recipeApi';
import { deleteFavorite } from '@/features/favorite';
import { AppIcon } from '@/shared/ui';

const props = defineProps<{
    recipe: Recipe;
    variant?: 'default' | 'favorite';
}>();

const emit = defineEmits<{
    open: [recipe: Recipe];
    favorite: [id: number];
    pin: [id: number];
    share: [id: number];
    comment: [id: number];
}>();

const favoritesCount = computed(() => props.recipe.favorites_count ?? 0);
const savingFavorite = ref(false);

const finishFavorite = (): void => {
    savingFavorite.value = false;
};

const addFavorite = (): void => {
    if (savingFavorite.value) {
        return;
    }

    savingFavorite.value = true;

    if (props.recipe.is_favorite) {
        deleteFavorite({ recipe_id: props.recipe.id })
            .then((removed) => {
                if (!removed) {
                    return;
                }

                props.recipe.is_favorite = false;
                props.recipe.favorites_count = Math.max(0, (props.recipe.favorites_count ?? 1) - 1);
                emit('favorite', props.recipe.id);
            })
            .finally(finishFavorite);

        return;
    }

    addRecipeFavorite(props.recipe.id, () => {
            props.recipe.is_favorite = true;
            props.recipe.favorites_count = (props.recipe.favorites_count ?? 0) + 1;
        }, finishFavorite);
};
</script>

<template>
    <article
        class="group relative flex w-full cursor-pointer flex-col overflow-hidden text-[#1d1d1d] transition-transform duration-200 hover:-translate-y-1"
        :class="variant === 'favorite' ? 'rounded-[26px] bg-[#e9eee9] shadow-[0_16px_35px_rgb(24_68_57_/_16%)]' : 'aspect-[380/523] rounded-[22px] border border-[#d5e0db] bg-white shadow-sm'"
        role="link"
        tabindex="0"
        :aria-label="`Открыть рецепт: ${recipe.name}`"
        @click="emit('open', recipe)"
        @keydown.enter.prevent="emit('open', recipe)"
        @keydown.space.prevent="emit('open', recipe)"
    >
        <div v-if="variant === 'favorite'" class="relative aspect-[4/5] overflow-hidden bg-[linear-gradient(145deg,#dce9df,#f4eee2)]">
            <img v-if="recipe.image_url" :src="recipe.image_url" :alt="recipe.name" class="absolute inset-0 size-full object-cover transition-transform duration-500 group-hover:scale-105" />
            <div v-else class="absolute inset-0 grid place-items-center text-[#6e927e]"><AppIcon name="leaf" tone="green" class="size-20" /></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#102f29]/95 via-[#102f29]/15 to-black/15" />
            <span class="absolute top-4 left-4 rounded-full border border-white/35 bg-[#173c34]/55 px-3 py-1.5 text-[10px] font-semibold tracking-[.16em] text-white backdrop-blur-md">РЕЦЕПТ</span>
            <button
                type="button"
                class="absolute top-3 right-3 flex items-center gap-1.5 rounded-full border border-white/60 bg-white/90 px-3 py-2 text-sm shadow-lg backdrop-blur transition-colors"
                :class="recipe.is_favorite ? 'text-[#d32f2f]' : 'text-[#24483e]'"
                :aria-label="recipe.is_favorite ? `Убрать из избранного ${recipe.name}` : `В избранное ${recipe.name}`"
                :aria-pressed="Boolean(recipe.is_favorite)"
                :disabled="savingFavorite"
                @click.stop="addFavorite"
            >
                <AppIcon name="heart" :tone="recipe.is_favorite ? 'red' : 'default'" class="size-5" />
                <span>{{ favoritesCount }}</span>
            </button>
            <div class="absolute inset-x-0 bottom-0 p-5 text-white sm:p-6">
                <p v-if="recipe.additional" class="pb-2 text-[11px] font-medium uppercase tracking-[.16em] text-white/75">{{ recipe.additional }}</p>
                <h2 class="font-[var(--title-font)] text-[clamp(20px,2vw,28px)] font-bold leading-tight">{{ recipe.name }}</h2>
                <div class="flex items-center justify-between gap-3 pt-4 text-xs text-white/80">
                    <span>Открыть подробный рецепт</span>
                    <AppIcon name="chevron" tone="white" class="size-4" />
                </div>
            </div>
        </div>

        <div v-else class="absolute inset-0 overflow-hidden bg-[linear-gradient(145deg,#dce9df,#f4eee2)]">
            <img v-if="recipe.image_url" :src="recipe.image_url" :alt="recipe.name" class="absolute inset-0 size-full object-cover transition-transform duration-500 group-hover:scale-105" />
            <div v-else class="absolute inset-0 grid place-items-center text-[#6e927e]"><AppIcon name="leaf" tone="green" class="size-20" /></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#102f29]/95 via-[#102f29]/15 to-black/15" />
            <button
                type="button"
                class="absolute top-3 right-3 flex items-center gap-1.5 rounded-full border border-white/60 bg-white/90 px-3 py-2 text-sm shadow-lg backdrop-blur"
                :class="recipe.is_favorite ? 'text-[#d32f2f]' : 'text-[#24483e]'"
                :aria-label="recipe.is_favorite ? `Убрать из избранного ${recipe.name}` : `В избранное ${recipe.name}`"
                :aria-pressed="Boolean(recipe.is_favorite)"
                :disabled="savingFavorite"
                @click.stop="addFavorite"
            >
                <AppIcon name="heart" :tone="recipe.is_favorite ? 'red' : 'default'" class="size-5" />
                <span>{{ favoritesCount }}</span>
            </button>

            <div class="absolute inset-x-0 bottom-0 p-5 text-white sm:p-6">
                <p v-if="recipe.additional" class="pb-2 text-[11px] font-medium uppercase tracking-[.16em] text-white/75">{{ recipe.additional }}</p>
                <h2 class="font-[var(--title-font)] text-[clamp(20px,2vw,28px)] font-bold leading-tight">{{ recipe.name }}</h2>
                <div class="flex items-center justify-between gap-3 pt-4 text-xs text-white/80">
                    <span>Открыть подробный рецепт</span>
                    <AppIcon name="chevron" tone="white" class="size-4" />
                </div>
            </div>
        </div>
    </article>
</template>
