<script setup lang="ts">
import { Favorite, type FavoritePageProps } from '@/widgets/favorite';

const props = defineProps<FavoritePageProps>();
</script>

<template>
    <Favorite :plant="props.plant" :recipe="props.recipe" />
</template>
