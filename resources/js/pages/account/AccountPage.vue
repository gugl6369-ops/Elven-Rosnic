<script setup lang="ts">
import type { AccountPageProps } from '@/entities/user';
import type { FavoritePolePlant, Pole } from '@/features/pole';
import { Account as AccountWidget } from '@/widgets/account';

const props = defineProps<AccountPageProps & {
    pole?: Pole | null;
    favoritePlants?: FavoritePolePlant[];
}>();
</script>

<template>
    <AccountWidget :user="props.user" :pole="props.pole" :favorite-plants="props.favoritePlants" :comments-count="props.user.comments" />
</template>
