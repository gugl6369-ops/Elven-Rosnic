<script setup lang="ts">
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AppHeader from '@/shared/ui/AppHeader.vue';
import ToastMessage from '@/shared/ui/ToastMessage.vue';

const page = usePage();
const showHeader = computed(() => !page.component.startsWith('admin/') && page.component !== 'ErrorPage');
</script>

<template>
    <AppHeader v-if="showHeader" />
    <slot />
    <ToastMessage />
</template>
