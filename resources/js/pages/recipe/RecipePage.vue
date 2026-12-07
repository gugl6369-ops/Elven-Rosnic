<script setup lang="ts">
import RecipeDetailView from '@/widgets/recipe-detail/ui/RecipeDetailView.vue';
import type { Recipe } from '@/entities/recipe';

const props = defineProps<{ recipe: Recipe; commentSort: 'newest' | 'oldest' }>();
</script>

<template>
    <RecipeDetailView :recipe="props.recipe" :comment-sort="props.commentSort" />
</template>
