<script setup lang="ts">
import { computed, ref } from 'vue';
import { BackgroundButton, PoleField, PolePlantPanel, type Pole } from '@/features/pole';
import { AppIcon, IconButton, StatCard } from '@/shared/ui';

type AccountUser = {
    username: string;
    name?: string | null;
    status?: string | null;
    avatar?: string | null;
    pole_id?: number | null;
    tiktok?: string | null;
    vk?: string | null;
    telegram?: string | null;
};

const props = withDefaults(defineProps<{
    user: AccountUser;
    pole?: Pole | null;
    rating?: number;
    commentsCount?: number;
}>(), {
    pole: null,
    rating: 0,
    commentsCount: 0,
});

const displayName = computed(() => props.user.name?.trim() || props.user.username);
const statusText = computed(() => props.user.status?.trim() || 'Расскажите о себе');
const initials = computed(() => displayName.value.slice(0, 2).toUpperCase());

const socials = computed(() => [
    { name: 'tiktok' as const, label: 'TikTok', href: props.user.tiktok },
    { name: 'vk' as const, label: 'ВКонтакте', href: props.user.vk },
    { name: 'telegram' as const, label: 'Telegram', href: props.user.telegram },
]);

const editing = ref(false);
const backgroundOverride = ref<string | null>(null);
const plants = computed(() => props.pole?.plants ?? []);
const backgroundUrl = computed(() => backgroundOverride.value || props.pole?.background || '/image/meadow.svg');
const sectionStyle = computed(() => ({
    backgroundImage: `url("${backgroundUrl.value}")`,
}));
</script>

<template>
    <section
        class="relative min-h-[calc(100dvh-4.5rem)] overflow-hidden bg-cover bg-center"
        :style="sectionStyle"
    >
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-black/10 via-transparent to-black/10" />

        <div class="relative mx-auto flex min-h-[calc(100dvh-4.5rem)] w-full max-w-6xl flex-col px-4 py-6 sm:px-6 sm:py-8">
            <div class="absolute top-6 right-4 sm:right-6">
                <IconButton label="Настройки" href="/settings" shape="square">
                    <AppIcon name="gear" />
                </IconButton>
            </div>

            <header class="mx-auto max-w-xl px-12 text-center text-white">
                <h1 class="text-3xl font-medium drop-shadow-[0_1px_2px_rgba(0,0,0,0.35)]">
                    {{ displayName }}
                </h1>
                <p class="mt-1 text-sm text-white/80">@{{ user.username }}</p>
                <p class="mt-3 flex items-center justify-center gap-2 text-sm drop-shadow-[0_1px_2px_rgba(0,0,0,0.35)]">
                    <span>{{ statusText }}</span>
                    <button type="button" class="text-white" aria-label="Редактировать статус">
                        <AppIcon name="pencil" />
                    </button>
                </p>
            </header>

            <div class="relative mt-8">
                <div class="grid items-center gap-6 md:grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)]">
                    <StatCard
                        class="justify-self-center md:justify-self-start"
                        label="Рейтинг"
                        :value="rating"
                    />

                    <div class="flex flex-col items-center gap-4">
                        <img
                            v-if="user.avatar"
                            :src="user.avatar"
                            alt=""
                            class="h-24 w-24 rounded-full border-[3px] border-white object-cover shadow-md"
                        />
                        <span
                            v-else
                            class="flex h-24 w-24 items-center justify-center rounded-full border-[3px] border-white bg-white/30 text-2xl font-semibold text-white"
                        >
                            {{ initials }}
                        </span>
                        <div class="flex items-center gap-3">
                            <IconButton
                                v-for="social in socials"
                                :key="social.name"
                                :label="social.label"
                                :href="social.href"
                            >
                                <AppIcon :name="social.name" />
                            </IconButton>
                        </div>
                    </div>

                    <StatCard
                        v-if="!editing"
                        class="justify-self-center md:justify-self-end"
                        label="Комментарии"
                        :value="commentsCount"
                    />
                </div>

                <div class="relative mt-16">
                    <BackgroundButton
                        v-if="editing"
                        class="absolute bottom-full left-0 z-10 mb-3"
                        :preview="backgroundUrl"
                        @select="backgroundOverride = $event"
                    />
                    <PoleField
                        :class="editing ? 'md:mr-96' : undefined"
                        :editing="editing"
                        :plants="plants"
                        @edit="editing = true"
                    />
                </div>

                <PolePlantPanel
                    v-if="editing"
                    class="absolute top-0 right-0 z-20 w-80"
                    :plants="plants"
                    @save="editing = false"
                />
            </div>
        </div>
    </section>
</template>
