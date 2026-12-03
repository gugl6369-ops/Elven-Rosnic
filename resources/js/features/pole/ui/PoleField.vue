<script setup lang="ts">
import { AppIcon, GlassPanel } from '@/shared/ui';
import type { PolePlant } from '@/features/pole/model/types';

defineProps<{
    editing?: boolean;
    plants?: PolePlant[];
}>();

defineEmits<{
    edit: [];
}>();

const plantStyle = (plant: PolePlant): Record<string, string> => ({
    left: `${plant.x}%`,
    top: `${plant.y}%`,
    transform: `translate(-50%, -50%) rotate(${plant.rotate}deg) scale(${plant.size})`,
});
</script>

<template>
    <component
        :is="editing ? 'div' : GlassPanel"
        class="relative min-h-72 w-full sm:min-h-80"
        :class="editing
            ? 'rounded-[28px] border border-white/75 bg-transparent px-4 py-6 text-white'
            : 'px-6 py-8 text-white sm:px-10'"
    >
        <button
            v-if="!editing"
            type="button"
            class="absolute top-5 right-5 z-10 text-white drop-shadow"
            aria-label="Редактировать поле"
            @click="$emit('edit')"
        >
            <AppIcon name="pencil" />
        </button>
        <div class="relative min-h-56">
            <template v-for="plant in plants" :key="plant.id">
                <img
                    v-if="plant.image_url"
                    :src="plant.image_url"
                    :alt="plant.name"
                    class="absolute h-28 w-20 object-contain drop-shadow-md"
                    :style="plantStyle(plant)"
                />
                <span
                    v-else
                    class="absolute flex h-16 w-16 items-center justify-center text-[#d6de6a] drop-shadow-md"
                    :style="plantStyle(plant)"
                    :aria-label="plant.name"
                >
                    <AppIcon name="leaf" class="h-10 w-10" />
                </span>
            </template>
            <p
                v-if="!editing"
                class="absolute inset-0 flex items-center justify-center text-center text-3xl font-medium drop-shadow-[0_1px_2px_rgba(0,0,0,0.35)]"
            >
                Все в твоей власти!
            </p>
        </div>
    </component>
</template>
