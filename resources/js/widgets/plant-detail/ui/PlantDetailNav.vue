<script setup lang="ts">
import { AppIcon } from '@/shared/ui';

const props = defineProps<{ activeSection: string }>();
const emit = defineEmits<{ navigate: [id: string] }>();

const sections = [
    { id: 'overview', label: 'Описание', icon: 'leaf' },
    { id: 'recipes', label: 'Рецепты', icon: 'water' },
    { id: 'similar', label: 'Похожие растения', icon: 'grip' },
    { id: 'comments', label: 'Комментарии', icon: 'comment' },
] as const;
</script>

<template>
    <nav class="plant-detail-nav" aria-label="Разделы карточки растения">
        <button
            v-for="section in sections"
            :key="section.id"
            type="button"
            class="plant-detail-nav__item"
            :class="{ 'plant-detail-nav__item--active': props.activeSection === section.id }"
            :aria-label="section.label"
            :aria-current="props.activeSection === section.id ? 'location' : undefined"
            @click="emit('navigate', section.id)"
        >
            <AppIcon :name="section.icon" class="h-6 w-6" />
            <span class="plant-detail-nav__label">{{ section.label }}</span>
        </button>
        <div class="plant-detail-nav__divider" />
        <button type="button" class="plant-detail-nav__item" aria-label="Поделиться">
            <AppIcon name="share" class="h-6 w-6" />
        </button>
    </nav>
</template>
