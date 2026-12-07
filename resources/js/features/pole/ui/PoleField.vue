<script setup lang="ts">
import { computed, ref } from 'vue';
import { AppIcon, GlassPanel } from '@/shared/ui';
import type { PolePlant } from '../model/types';

const props = defineProps<{ editing?: boolean; plants?: PolePlant[] }>();
const emit = defineEmits<{ edit: []; move: [id: number, x: number, y: number] }>();
const field = ref<HTMLElement | null>(null);
const dragging = ref<number | null>(null);
const dragOffset = ref({ x: 0, y: 0 });
const plantStyle = (plant: PolePlant) => ({
    left: `${plant.x}%`, top: `${plant.y}%`,
    transform: `translate(-50%, -50%) rotate(${plant.rotate}deg) scale(${plant.size})`,
});

const startDrag = (event: PointerEvent, id: number) => {
    if (!props.editing || !field.value) return;
    event.preventDefault();
    const bounds = field.value.getBoundingClientRect();
    const plant = props.plants?.find((item) => item.id === id);
    if (!plant) return;
    dragOffset.value = {
        x: event.clientX - bounds.left - Number(plant.x) / 100 * bounds.width,
        y: event.clientY - bounds.top - Number(plant.y) / 100 * bounds.height,
    };
    dragging.value = id;
    field.value.setPointerCapture(event.pointerId);
};

const moveDrag = (event: PointerEvent) => {
    if (dragging.value === null || !field.value) return;
    const bounds = field.value.getBoundingClientRect();
    const plant = props.plants?.find(({ id }) => id === dragging.value);
    if (!plant || !bounds.width || !bounds.height) return;

    const radians = Math.abs(Number(plant.rotate) * Math.PI / 180);
    const size = Number(plant.size);
    const width = (80 * Math.abs(Math.cos(radians)) + 112 * Math.abs(Math.sin(radians))) * size;
    const height = (112 * Math.abs(Math.cos(radians)) + 80 * Math.abs(Math.sin(radians))) * size;
    const minX = width / bounds.width * 50;
    const minY = height / bounds.height * 50;
    const x = Math.min(100 - minX, Math.max(minX, (event.clientX - bounds.left - dragOffset.value.x) / bounds.width * 100));
    const y = Math.min(100 - minY, Math.max(minY, (event.clientY - bounds.top - dragOffset.value.y) / bounds.height * 100));
    emit('move', dragging.value, x, y);
};

const stopDrag = (event: PointerEvent) => {
    if (field.value?.hasPointerCapture(event.pointerId)) field.value.releasePointerCapture(event.pointerId);
    dragging.value = null;
};

const panelClass = computed(() => props.editing
    ? 'rounded-[28px] border border-white/75 bg-white/10 px-4 py-5 text-white'
    : 'px-6 py-8 text-white sm:px-10');
</script>

<template>
    <component :is="editing ? 'div' : GlassPanel" class="relative min-h-80 w-full overflow-hidden" :class="panelClass">
        <button
            v-if="!editing"
            type="button"
            class="absolute right-5 top-5 z-10 cursor-pointer text-white drop-shadow"
            aria-label="Редактировать поле"
            @click="emit('edit')"
        >
            <AppIcon name="pencil" />
        </button>
        <div
            ref="field"
            class="relative min-h-72 touch-none"
            @pointermove="moveDrag"
            @pointerup="stopDrag"
            @pointercancel="stopDrag"
        >
            <button
                v-for="plant in plants"
                :key="plant.id"
                type="button"
                class="absolute flex h-28 w-20 items-center justify-center rounded-xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-white"
                :class="editing ? (dragging === plant.id ? 'z-10 cursor-grabbing' : 'cursor-grab') : 'cursor-default'"
                :style="plantStyle(plant)"
                :aria-label="editing ? `Переместить ${plant.name}` : plant.name"
                :title="plant.name"
                @pointerdown="startDrag($event, plant.id)"
                @dragstart.prevent
            >
                <img v-if="plant.image_url" :src="plant.image_url" :alt="plant.name" class="pointer-events-none h-full w-full object-contain drop-shadow-md" />
                <AppIcon v-else name="leaf" tone="bright" class="pointer-events-none h-10 w-10 drop-shadow-md" />
            </button>
            <p
                v-if="!editing && !plants?.length"
                class="pointer-events-none absolute inset-0 flex items-center justify-center px-6 text-center text-3xl font-medium drop-shadow-[0_1px_2px_rgba(0,0,0,0.35)]"
            >
                Добавьте избранные растения на своё поле
            </p>
        </div>
    </component>
</template>
