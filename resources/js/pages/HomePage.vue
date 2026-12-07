<script setup lang="ts">
import { Home, type HomePageProps } from '@/widgets/home';

const props = defineProps<HomePageProps>();
</script>

<template>
    <Home
        :story="props.story"
        :plant="props.plant"
        :recent-favorites="props.recentFavorites"
        :random="props.random"
    />
</template>
