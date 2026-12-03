<script setup lang="ts">
import GlassPanel from './GlassPanel.vue';

defineProps<{
    label: string;
    value: number | string;
}>();
</script>

<template>
    <GlassPanel class="w-36 px-5 py-4 text-white sm:w-44">
        <p class="text-sm font-medium text-white/90">{{ label }}</p>
        <p class="mt-3 text-5xl font-semibold leading-none tracking-tight">{{ value }}</p>
    </GlassPanel>
</template>
