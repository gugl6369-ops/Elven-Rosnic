<script setup lang="ts">
import { computed, onUnmounted, ref, watch } from 'vue';
import type { Story } from '@/entities/story/model/types';

const props = withDefaults(defineProps<{ story?: Story[] }>(), { story: () => [] });
const activeIndex = ref<number | null>(null);
const progress = ref(0);
const activeStory = computed(() => activeIndex.value === null ? null : props.story[activeIndex.value] ?? null);
let timer: ReturnType<typeof setInterval> | undefined;

const clearTimer = (): void => {
    if (timer) clearInterval(timer);
    timer = undefined;
};
const close = (): void => { activeIndex.value = null; };
const open = (id: number): void => {
    activeIndex.value = props.story.findIndex((item) => item.id === id);
};
const next = (): void => {
    if (activeIndex.value === null) return;
    if (activeIndex.value < props.story.length - 1) activeIndex.value++;
    else close();
};
const previous = (): void => {
    if (activeIndex.value === null) return;
    if (activeIndex.value > 0) activeIndex.value--;
    else progress.value = 0;
};
const onKeydown = (event: KeyboardEvent): void => {
    if (activeIndex.value === null) return;
    if (event.key === 'Escape') close();
    if (event.key === 'ArrowRight') next();
    if (event.key === 'ArrowLeft') previous();
};
const updateVideoProgress = (event: Event): void => {
    const video = event.currentTarget as HTMLVideoElement;
    if (video.duration) progress.value = (video.currentTime / video.duration) * 100;
};

watch([activeIndex, () => props.story], ([index]) => {
    clearTimer();
    progress.value = 0;
    if (index !== null) {
        timer = setInterval(() => {
            if (activeStory.value?.media_type === 'video') return;
            progress.value += 2;
            if (progress.value >= 100) next();
        }, 100);
    }
}, { immediate: true });

watch(activeIndex, (index) => {
    if (index === null) {
        document.removeEventListener('keydown', onKeydown);
        document.body.style.overflow = '';
        return;
    }
    document.addEventListener('keydown', onKeydown);
    document.body.style.overflow = 'hidden';
});

onUnmounted(() => {
    clearTimer();
    document.removeEventListener('keydown', onKeydown);
    document.body.style.overflow = '';
});
</script>

<template>
    <section>
        <h2 class="text-sm text-[#6d7c77]">Новости Эльфийского росника</h2>
        <ul class="flex gap-3 overflow-x-auto pt-3 pb-1">
            <li v-for="item in props.story" :key="item.id" class="shrink-0">
                <button
                    type="button"
                    class="block h-14 w-14 cursor-pointer overflow-hidden rounded-full border-[3px] border-[#2f6b4f] bg-[#e7f0ea] transition-transform hover:scale-105 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2f6b4f]"
                    :title="item.caption || undefined"
                    :aria-label="item.caption || 'Открыть историю'"
                    @click="open(item.id)"
                >
                    <video v-if="item.media_type === 'video'" :src="item.media_url" class="h-full w-full object-cover" muted preload="metadata" />
                    <img v-else :src="item.media_url" alt="" class="h-full w-full object-cover" />
                </button>
            </li>
        </ul>

        <Teleport to="body">
            <div v-if="activeStory" class="fixed inset-0 z-[100] grid place-items-center bg-[#07110f]/90 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-label="Просмотр истории" @click.self="close">
                <button type="button" class="absolute top-4 right-5 z-20 grid size-11 cursor-pointer place-items-center rounded-full bg-white/10 text-3xl text-white hover:bg-white/20" aria-label="Закрыть истории" @click="close">×</button>

                <button v-if="activeIndex > 0" type="button" class="absolute left-[max(18px,calc(50%-300px))] z-20 grid size-11 cursor-pointer place-items-center rounded-full bg-white/10 text-3xl text-white hover:bg-white/20 max-[600px]:left-5" aria-label="Предыдущая история" @click="previous">‹</button>
                <div class="relative h-[82vh] min-h-[420px] max-h-[820px] w-[min(420px,calc(100vw-32px))] overflow-hidden rounded-[26px] bg-black shadow-2xl">
                    <video
                        v-if="activeStory.media_type === 'video'"
                        :key="activeStory.id"
                        :src="activeStory.media_url"
                        class="absolute inset-0 size-full object-contain"
                        autoplay
                        muted
                        playsinline
                        controls
                        @timeupdate="updateVideoProgress"
                        @ended="next"
                    />
                    <img v-else :src="activeStory.media_url" :alt="activeStory.caption || 'История'" class="absolute inset-0 size-full object-cover" />
                    <div class="pointer-events-none absolute inset-x-0 top-0 z-10 bg-gradient-to-b from-black/75 to-transparent p-4">
                        <div class="flex gap-1 pb-4" aria-hidden="true">
                            <span v-for="(item, index) in props.story" :key="item.id" class="h-[3px] flex-1 overflow-hidden rounded-full bg-white/40">
                                <i class="block h-full bg-white" :style="{ width: index < activeIndex ? '100%' : index === activeIndex ? `${progress}%` : '0%' }" />
                            </span>
                        </div>
                        <div class="flex items-center gap-3">
                            <img v-if="activeStory.author?.avatar" :src="activeStory.author.avatar" alt="" class="size-9 rounded-full object-cover" />
                            <span v-else class="grid size-9 place-items-center rounded-full bg-white/20 text-sm font-semibold text-white">{{ (activeStory.author?.name || 'Э').slice(0, 1) }}</span>
                            <div class="min-w-0 text-white">
                                <strong class="block overflow-hidden text-ellipsis whitespace-nowrap text-sm">{{ activeStory.author?.name || 'Эльфийский росник' }}</strong>
                                <span v-if="activeStory.author?.username" class="text-xs text-white/70">@{{ activeStory.author.username }}</span>
                            </div>
                        </div>
                    </div>
                    <div v-if="activeStory.caption || activeStory.link_url" class="absolute inset-x-0 bottom-0 z-10 bg-gradient-to-t from-black/85 to-transparent px-5 pt-16 pb-5 text-white">
                        <p v-if="activeStory.caption" class="text-sm leading-relaxed">{{ activeStory.caption }}</p>
                        <a v-if="activeStory.link_url" :href="activeStory.link_url" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex cursor-pointer rounded-full bg-white px-4 py-2 text-xs font-semibold text-[#1e3f3a]">Открыть</a>
                    </div>
                </div>
                <button v-if="activeIndex < props.story.length - 1" type="button" class="absolute right-[max(18px,calc(50%-300px))] z-20 grid size-11 cursor-pointer place-items-center rounded-full bg-white/10 text-3xl text-white hover:bg-white/20 max-[600px]:right-5" aria-label="Следующая история" @click="next">›</button>
            </div>
        </Teleport>
    </section>
</template>
