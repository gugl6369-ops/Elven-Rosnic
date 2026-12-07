<script setup lang="ts">
import type { PlantTag } from '@/entities/plant/model/types';

const props = defineProps<{ tags?: PlantTag[] }>();

const categories = [
    { key: 'эффекты', title: 'Эффекты', tone: 'gold' },
    { key: 'противопоказания', title: 'Противопоказания', tone: 'rose' },
    { key: 'возможные применения', title: 'Возможные применения', tone: 'blue' },
] as const;

const toneClasses = {
    gold: 'text-[#b98c2a]',
    rose: 'text-[#a95252]',
    blue: 'text-[#438ba0]',
} as const;
</script>

<template>
    <div class="grid gap-3 pb-[14px] md:grid-cols-2">
        <section
            v-for="category in categories"
            :key="category.key"
            class="min-h-44 p-[clamp(20px,2.4vw,34px)] rounded-[25px] border border-[#edf0ed] bg-white shadow-[0_8px_26px_rgb(29_64_57_/_3%)] max-[700px]:rounded-[19px]"
        >
            <h3 class="text-xl font-bold" :class="toneClasses[category.tone]">{{ category.title }}</h3>
            <div class="flex flex-wrap gap-2 pt-5">
                <span
                    v-for="tag in props.tags?.filter((item) => item.category === category.key) ?? []"
                    :key="tag.id"
                    class="px-[11px] py-2 rounded-lg border border-current text-[#536a62] text-xs leading-[1.35]"
                    :class="toneClasses[category.tone]"
                >
                    {{ tag.name }}
                </span>
                <p v-if="!props.tags?.some((item) => item.category === category.key)" class="text-sm text-[#73827d]">
                    Нет данных для этой категории.
                </p>
            </div>
        </section>
    </div>
</template>
