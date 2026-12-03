<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(defineProps<{
    label: string;
    href?: string | null;
    shape?: 'circle' | 'square';
}>(), {
    href: null,
    shape: 'circle',
});

const tag = computed(() => (props.href ? 'a' : 'button'));
</script>

<template>
    <component
        :is="tag"
        :href="href || undefined"
        :type="href ? undefined : 'button'"
        :target="href ? '_blank' : undefined"
        :rel="href ? 'noopener noreferrer' : undefined"
        :aria-label="label"
        class="inline-flex items-center justify-center bg-white text-[#21483f] shadow-sm transition hover:bg-white/90"
        :class="shape === 'circle' ? 'h-10 w-10 rounded-full' : 'h-11 w-11 rounded-2xl'"
    >
        <slot />
    </component>
</template>
