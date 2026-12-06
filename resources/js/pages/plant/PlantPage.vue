<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { Plant, PlantGenus } from '@/entities/plant';
import PlantDetailView from '@/widgets/plant-detail/ui/PlantDetailView.vue';

type PlantPageData = {
    genus?: PlantGenus | PlantGenus[];
    plants?: Plant[];
    plantId?: number;
    plant_id?: number;
    commentSort?: 'newest' | 'oldest';
};

const props = defineProps<PlantPageData & { '0'?: PlantPageData }>();
const nestedData = computed(() => props['0']);
const plants = computed(() => props.plants ?? nestedData.value?.plants ?? []);
const genus = computed<PlantGenus>(() => {
    const rawGenus = props.genus ?? nestedData.value?.genus;
    const resolvedGenus = Array.isArray(rawGenus) ? rawGenus[0] : rawGenus;

    return resolvedGenus ?? plants.value[0]?.genus ?? {
        id: plants.value[0]?.genus_id ?? 0,
        name: plants.value[0]?.name ?? 'Растения',
        subname: '',
    };
});
const initialPlantId = computed(() => {
    const pathId = window.location.pathname.match(/\/plant\/(\d+)/)?.[1];

    return props.plantId ?? props.plant_id ?? nestedData.value?.plantId ?? (pathId ? Number(pathId) : undefined);
});
const commentSort = computed(() => props.commentSort ?? nestedData.value?.commentSort ?? 'newest');

const close = (): void => {
    router.visit('/');
};
</script>

<template>
    <PlantDetailView
        :genus="genus"
        :plants="plants"
        :initial-plant-id="initialPlantId"
        :comment-sort="commentSort"
        @close="close"
    />
</template>
