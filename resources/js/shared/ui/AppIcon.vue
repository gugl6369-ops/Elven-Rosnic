<script setup lang="ts">
import { computed } from 'vue';

type IconName = 'gear' | 'pencil' | 'tiktok' | 'vk' | 'telegram' | 'swap' | 'leaf' | 'trash' | 'grip' | 'plus' | 'save' | 'heart' | 'pin' | 'share' | 'comment' | 'heartLine' | 'water' | 'sun' | 'thermo' | 'ruler' | 'book' | 'mortar' | 'chevron';
type IconTone = 'default' | 'white' | 'red' | 'green' | 'bright' | 'muted' | 'teal';

const props = withDefaults(defineProps<{ name: IconName; tone?: IconTone }>(), { tone: 'default' });
const assets = import.meta.glob<string>('../../assets/icons/*.svg', { eager: true, import: 'default', query: '?url' });
const iconSrc = computed(() => assets[`../../assets/icons/${props.name}${props.tone === 'default' ? '' : `-${props.tone}`}.svg`] ?? assets[`../../assets/icons/${props.name}.svg`]);
</script>

<template>
    <img :src="iconSrc" class="h-5 w-5 object-contain" alt="" aria-hidden="true" />
</template>
