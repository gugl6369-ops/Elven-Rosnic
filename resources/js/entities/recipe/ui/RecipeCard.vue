<script setup lang="ts">
import { computed, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import type { Recipe } from '@/entities/recipe/model/types';
import { deleteFavorite } from '@/shared/lib';
import { AppIcon } from '@/shared/ui';

const props = defineProps<{
    recipe: Recipe;
}>();

const emit = defineEmits<{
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

    router.post('/favorites', { recipe_id: props.recipe.id }, {
        preserveScroll: true,
        onFinish: finishFavorite,
    });
};
</script>

<template>
    <article class="flex w-full flex-col overflow-hidden rounded-[22px] border border-[#d5e0db] bg-white text-[#1d1d1d] shadow-sm">
        <div class="relative px-3 pt-3 pb-2">
            <button
                type="button"
                class="absolute top-3 left-3 text-[#243f38]"
                :aria-label="`Отметить ${recipe.name}`"
                @click="$emit('pin', recipe.id)"
            >
                <AppIcon name="pin" />
            </button>
            <button
                type="button"
                class="absolute top-3 right-3 flex items-center gap-1 text-sm text-[#243f38]"
                :class="recipe.is_favorite ? 'text-[#1f6b45]' : ''"
                :aria-label="`В избранное ${recipe.name}`"
                @click="addFavorite"
            >
                <AppIcon name="heart" />
                <span>{{ favoritesCount }}</span>
            </button>

            <div class="flex h-40 items-center justify-center">
                <img
                    v-if="recipe.image_url"
                    :src="recipe.image_url"
                    :alt="recipe.name"
                    class="max-h-full object-contain"
                />
                <AppIcon v-else name="leaf" class="h-16 w-16 text-[#7dae72]" />
            </div>

            <h3 class="mt-2 text-sm font-semibold">{{ recipe.name }}</h3>
            <p v-if="recipe.additional" class="text-[11px] text-[#8aa097]">{{ recipe.additional }}</p>
        </div>

        <div class="relative mt-auto flex items-center justify-around bg-[#1e4d42] px-3 py-2.5 text-white">
            <span
                class="absolute top-0 left-1/2 h-3 w-5 -translate-x-1/2 -translate-y-full bg-[#1e4d42] [clip-path:polygon(50%_0,100%_100%,0_100%)]"
                aria-hidden="true"
            />
            <button type="button" :aria-label="`Сохранить ${recipe.name}`" @click="$emit('pin', recipe.id)">
                <AppIcon name="pin" />
            </button>
            <button type="button" :aria-label="`Поделиться ${recipe.name}`" @click="$emit('share', recipe.id)">
                <AppIcon name="share" />
            </button>
            <button type="button" :aria-label="`Комментарии ${recipe.name}`" @click="$emit('comment', recipe.id)">
                <AppIcon name="comment" />
            </button>
        </div>
    </article>
</template>
