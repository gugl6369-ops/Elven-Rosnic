<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { AppButton } from '@/shared/ui';

const logout = () => {
    router.post('/logout');
};
</script>

<template>
    <h1> НАЧАЛО </h1>
    <form @submit.prevent="logout">
        <AppButton type="submit">Выйти</AppButton>
    </form>
</template>

<style scoped>

</style>
