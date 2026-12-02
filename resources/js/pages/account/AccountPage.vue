<script setup lang="ts">
import type { AccountPageProps } from '@/entities/user';
import type { Pole } from '@/features/pole';
import { Account as AccountWidget } from '@/widgets/account';

const props = defineProps<AccountPageProps & {
    pole?: Pole | null;
}>();
</script>

<template>
    <AccountWidget :user="props.user" :pole="props.pole" />
</template>
