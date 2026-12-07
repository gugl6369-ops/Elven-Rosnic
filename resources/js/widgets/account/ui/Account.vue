<script setup lang="ts">
import { computed, onBeforeUnmount, ref } from 'vue';
import { BackgroundButton, PoleField, PolePlantPanel, savePole, type FavoritePolePlant, type Pole, type PolePlant } from '@/features/pole';
import { AppIcon, IconButton, StatCard } from '@/shared/ui';

type AccountUser = {
    username: string; name?: string | null; status?: string | null; avatar?: string | null; pole_id?: number | null;
    tiktok?: string | null; vk?: string | null; telegram?: string | null;
};

const props = withDefaults(defineProps<{
    user: AccountUser; pole?: Pole | null; favoritePlants?: FavoritePolePlant[]; commentsCount?: number;
}>(), { pole: null, favoritePlants: () => [], commentsCount: 0 });

const displayName = computed(() => props.user.name?.trim() || props.user.username);
const statusText = computed(() => props.user.status?.trim() || 'Расскажите о себе');
const initials = computed(() => displayName.value.slice(0, 2).toUpperCase());
const socials = computed(() => [
    { name: 'tiktok' as const, label: 'TikTok', href: props.user.tiktok },
    { name: 'vk' as const, label: 'ВКонтакте', href: props.user.vk },
    { name: 'telegram' as const, label: 'Telegram', href: props.user.telegram },
].filter(({ href }) => Boolean(href?.trim())));

const editing = ref(false);
const fieldPlants = ref<PolePlant[]>([]);
const backgroundFile = ref<File | null>(null);
const backgroundPreview = ref<string | null>(null);
const plants = computed(() => editing.value ? fieldPlants.value : props.pole?.plants ?? []);
const availablePlants = computed(() => props.favoritePlants.filter(({ id }) => !fieldPlants.value.some((plant) => plant.id === id)));
const backgroundUrl = computed(() => backgroundPreview.value || props.pole?.background || '/image/meadow.svg');
const sectionStyle = computed(() => ({ backgroundImage: `url("${backgroundUrl.value}")` }));

const releasePreview = () => {
    if (backgroundPreview.value) URL.revokeObjectURL(backgroundPreview.value);
    backgroundPreview.value = null;
    backgroundFile.value = null;
};

const startEditing = () => {
    fieldPlants.value = (props.pole?.plants ?? []).map((plant) => ({ ...plant }));
    editing.value = true;
};

const cancelEditing = () => {
    editing.value = false;
    releasePreview();
};

const selectBackground = (file: File) => {
    releasePreview();
    backgroundFile.value = file;
    backgroundPreview.value = URL.createObjectURL(file);
};

const addPlant = (id: number) => {
    if (fieldPlants.value.length >= 8) return;
    const plant = props.favoritePlants.find((item) => item.id === id);
    if (!plant || fieldPlants.value.some((item) => item.id === id)) return;
    const index = fieldPlants.value.length;
    fieldPlants.value.push({ ...plant, x: 15 + (index % 4) * 23, y: index < 4 ? 25 : 75, size: 1, rotate: 0 });
};

const movePlant = (id: number, x: number, y: number) => {
    fieldPlants.value = fieldPlants.value.map((plant) => plant.id === id ? { ...plant, x, y } : plant);
};

const saveChanges = () => savePole(fieldPlants.value, backgroundFile.value, {
    preserveScroll: true,
    onSuccess: () => { editing.value = false; releasePreview(); },
});

onBeforeUnmount(releasePreview);
</script>

<template>
    <section class="page-shell relative min-h-[calc(100dvh-4.5rem)] overflow-hidden bg-cover bg-center" :style="sectionStyle">
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-black/20 via-black/5 to-black/25" />

        <div class="relative mx-auto flex min-h-[calc(100dvh-4.5rem)] w-full max-w-6xl flex-col gap-8 px-4 py-6 sm:px-6 sm:py-8">
            <header class="grid w-full max-w-xl justify-items-center gap-2 self-center px-4 text-center text-white">
                <h1 class="text-3xl font-medium drop-shadow-[0_1px_2px_rgba(0,0,0,0.35)]">{{ displayName }}</h1>
                <p class="text-sm text-white/90">@{{ user.username }}</p>
                <p class="flex items-center justify-center gap-2 text-sm drop-shadow-[0_1px_2px_rgba(0,0,0,0.35)]">
                    <span>{{ statusText }}</span>
                    <button type="button" class="cursor-pointer text-white" aria-label="Редактировать статус"><AppIcon name="pencil" /></button>
                </p>
            </header>

            <div class="grid grid-cols-2 items-center gap-6 md:grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)]">
                <div class="col-span-2 flex flex-col items-center gap-4 md:col-span-1 md:col-start-2">
                    <img v-if="user.avatar" :src="user.avatar" alt="" class="h-24 w-24 rounded-full border-[3px] border-white object-cover shadow-md" />
                    <span v-else class="flex h-24 w-24 items-center justify-center rounded-full border-[3px] border-white bg-white/30 text-2xl font-semibold text-white">{{ initials }}</span>
                    <div class="flex items-center gap-3">
                        <IconButton v-for="social in socials" :key="social.name" :label="social.label" :href="social.href"><AppIcon :name="social.name" /></IconButton>
                    </div>
                </div>
                <StatCard v-if="!editing" class="col-span-2 justify-self-center md:col-span-1 md:col-start-3 md:justify-self-end" label="Комментарии" :value="commentsCount" />
            </div>

            <div class="grid items-start gap-4 pt-4" :class="editing ? 'lg:grid-cols-[minmax(0,1fr)_22rem]' : 'grid-cols-1'">
                <div class="min-w-0 space-y-3">
                    <BackgroundButton v-if="editing" :preview="backgroundUrl" @select="selectBackground" />
                    <PoleField :editing="editing" :plants="plants" @edit="startEditing" @move="movePlant" />
                </div>

                <PolePlantPanel
                    v-if="editing"
                    class="min-w-0"
                    :plants="fieldPlants"
                    :available-plants="availablePlants"
                    @add="addPlant"
                    @remove="fieldPlants = fieldPlants.filter(({ id }) => id !== $event)"
                    @clear="fieldPlants = []"
                    @cancel="cancelEditing"
                    @save="saveChanges"
                />
            </div>
        </div>
    </section>
</template>
