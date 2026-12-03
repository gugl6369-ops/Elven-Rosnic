<script setup lang="ts">
import type { PlantTag } from '@/entities/plant/model/types';

const props = defineProps<{ tags?: PlantTag[] }>();

const categories = [
    { key: 'эффекты', title: 'Эффекты', tone: 'gold' },
    { key: 'противопоказания', title: 'Противопоказания', tone: 'rose' },
    { key: 'возможные применения', title: 'Возможные применения', tone: 'blue' },
] as const;
</script>

<template>
    <div class="grid gap-3 md:grid-cols-2">
        <section
            v-for="category in categories"
            :key="category.key"
            class="plant-detail-panel min-h-44"
            :class="`plant-detail-panel--${category.tone}`"
        >
            <h3 class="plant-detail-panel__title">{{ category.title }}</h3>
            <div class="mt-5 flex flex-wrap gap-2">
                <span
                    v-for="tag in props.tags?.filter((item) => item.category === category.key) ?? []"
                    :key="tag.id"
                    class="plant-tag"
                >
                    {{ tag.name }}
                </span>
                <p v-if="!props.tags?.some((item) => item.category === category.key)" class="text-sm text-[#73827d]">
                    Информация появится в карточке растения.
                </p>
            </div>
        </section>
    </div>
</template>
