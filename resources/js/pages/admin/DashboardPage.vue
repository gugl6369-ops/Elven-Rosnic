<script setup lang="ts">
import { computed, ref } from 'vue';
import { PlantCard, openPlant, type Plant } from '@/entities/plant';
import type { AdminStory } from '@/entities/story/model/types';
import { deleteStory, StoryFormModal } from '@/features/story';
import AdminLayout from '@/widgets/admin/ui/AdminLayout.vue';

const props = withDefaults(defineProps<{
    stories?: AdminStory[];
    popularPlants?: Plant[];
    stats?: { users?: number; plants?: number; recipes?: number };
}>(), {
    stories: () => [],
    popularPlants: () => [],
    stats: () => ({}),
});

const popularGroups = computed(() => {
    const groups = new Map<number, Plant[]>();
    for (const plant of props.popularPlants) {
        const group = groups.get(plant.genus_id) ?? [];
        group.push(plant);
        groups.set(plant.genus_id, group);
    }
    return [...groups.values()];
});

const viewPlant = (plant: Plant): void => openPlant(plant.id);
const modalOpen = ref(false);
const editing = ref<AdminStory | null>(null);
const deletingId = ref<number | null>(null);
const openForm = (story: AdminStory | null = null): void => { editing.value = story; modalOpen.value = true; };
const closeForm = (): void => { modalOpen.value = false; editing.value = null; };
const removeStory = (story: AdminStory): void => {
    if (deletingId.value !== null || !window.confirm('Удалить эту историю?')) return;
    deletingId.value = story.id;
    deleteStory(story.id, () => { deletingId.value = null; });
};
const formatDate = (value: string): string => new Intl.DateTimeFormat('ru-RU', { dateStyle: 'medium' }).format(new Date(value));
</script>

<template>
    <AdminLayout>
        <div class="grid grid-cols-[minmax(0,1fr)_minmax(350px,.95fr)] gap-[clamp(42px,7vw,130px)] text-[#203f39] max-[1250px]:grid-cols-[minmax(0,1fr)_minmax(300px,.8fr)] max-[1250px]:gap-[42px] max-[900px]:grid-cols-1 max-[900px]:gap-5">
            <section>
                <h1 class="pb-[60px] text-[30px] font-medium max-[900px]:pb-10">Админ панель</h1>

                <section class="pb-[76px] max-[900px]:pb-12">
                    <div class="flex items-center justify-between gap-3 pb-[22px] max-[600px]:items-start">
                        <h2 class="text-[19px] font-medium">Истории сайта</h2>
                        <button type="button" class="min-h-10 cursor-pointer rounded-[13px] bg-[#1d6256] px-4 text-sm text-white transition-colors hover:bg-[#286254]" @click="openForm()">＋ Добавить</button>
                    </div>
                    <div v-if="props.stories.length" class="grid gap-3">
                        <article v-for="story in props.stories" :key="story.id" class="grid grid-cols-[76px_minmax(0,1fr)_auto] items-center gap-3 rounded-2xl border border-[#e2e9e5] p-3 max-[600px]:grid-cols-[60px_minmax(0,1fr)]">
                            <div class="h-[76px] w-[76px] overflow-hidden rounded-xl bg-[#f1f5f3] [&_img]:h-full [&_img]:w-full [&_img]:object-cover [&_video]:h-full [&_video]:w-full [&_video]:object-cover max-[600px]:h-[60px] max-[600px]:w-[60px]">
                                <video v-if="story.media_type === 'video'" :src="story.media_url" muted playsinline />
                                <img v-else :src="story.media_url" :alt="story.caption || 'История'">
                            </div>
                            <div class="grid min-w-0 gap-1">
                                <strong class="overflow-hidden text-ellipsis whitespace-nowrap text-sm">{{ story.caption || 'История без подписи' }}</strong>
                                <span class="text-[11px] text-[#788780]">{{ formatDate(story.active_from) }} — {{ formatDate(story.active_until) }}</span>
                                <span class="text-[11px]" :class="story.is_active ? 'text-[#1d6256]' : 'text-[#788780]'">{{ story.is_active ? 'Активна' : 'Выключена' }}</span>
                            </div>
                            <div class="flex items-center gap-1 max-[600px]:col-start-2 max-[600px]:flex-wrap">
                                <button type="button" class="cursor-pointer rounded-xl px-3 py-2 text-sm text-[#1d6256] hover:bg-[#edf5f1]" @click="openForm(story)">Редактировать</button>
                                <button type="button" class="cursor-pointer rounded-xl px-3 py-2 text-sm text-[#b52f35] hover:bg-[#fff4f4] disabled:cursor-wait disabled:opacity-50" :disabled="deletingId === story.id" @click="removeStory(story)">{{ deletingId === story.id ? 'Удаление…' : 'Удалить' }}</button>
                            </div>
                        </article>
                    </div>
                    <div v-else class="grid gap-3 rounded-2xl border border-dashed border-[#cbd8d3] p-5 text-sm leading-relaxed text-[#788780]"><p>Историй пока нет. Добавьте первую историю для главной страницы.</p><button type="button" class="w-fit cursor-pointer rounded-xl bg-[#1d6256] px-4 py-2 text-white hover:bg-[#286254]" @click="openForm()">＋ Добавить историю</button></div>
                </section>

                <section class="max-w-[450px] pb-[76px] max-[900px]:pb-12">
                    <h2 class="pb-[22px] text-[19px] font-medium">Статистика сайта</h2>
                    <div v-if="Object.keys(props.stats).length" class="grid gap-[15px]">
                        <div v-if="props.stats.users !== undefined" class="grid grid-cols-[minmax(0,1fr)_76px] items-center gap-[22px] border-b border-[#c9d0cd] pb-3 max-[600px]:grid-cols-[minmax(0,1fr)_58px] max-[600px]:gap-3">
                            <span class="rounded-[18px] bg-[#064b40] px-4 py-2 text-sm text-white max-[600px]:px-3 max-[600px]:text-xs">Зарегистрировано пользователей</span><strong class="justify-self-center rounded-[14px] bg-[#064b40] px-[14px] py-0.5 text-[25px] leading-[1.1] font-medium text-white">{{ props.stats.users }}</strong>
                        </div>
                        <div v-if="props.stats.plants !== undefined" class="grid grid-cols-[minmax(0,1fr)_76px] items-center gap-[22px] border-b border-[#c9d0cd] pb-3 max-[600px]:grid-cols-[minmax(0,1fr)_58px] max-[600px]:gap-3">
                            <span class="rounded-[18px] bg-[#064b40] px-4 py-2 text-sm text-white max-[600px]:px-3 max-[600px]:text-xs">Карточек растений</span><strong class="justify-self-center rounded-[14px] bg-[#064b40] px-[14px] py-0.5 text-[25px] leading-[1.1] font-medium text-white">{{ props.stats.plants }}</strong>
                        </div>
                        <div v-if="props.stats.recipes !== undefined" class="grid grid-cols-[minmax(0,1fr)_76px] items-center gap-[22px] border-b border-[#c9d0cd] pb-3 max-[600px]:grid-cols-[minmax(0,1fr)_58px] max-[600px]:gap-3">
                            <span class="rounded-[18px] bg-[#064b40] px-4 py-2 text-sm text-white max-[600px]:px-3 max-[600px]:text-xs">Рецептов</span><strong class="justify-self-center rounded-[14px] bg-[#064b40] px-[14px] py-0.5 text-[25px] leading-[1.1] font-medium text-white">{{ props.stats.recipes }}</strong>
                        </div>
                    </div>
                    <p v-else class="text-sm leading-relaxed text-[#788780]">Статистика появится, когда сервер передаст её странице.</p>
                </section>
            </section>

            <section class="pt-[6px] max-[900px]:pt-0">
                <h2 class="pb-[22px] text-[19px] font-medium">Популярное на сайте</h2>
                <div v-if="popularGroups.length" class="grid grid-cols-2 gap-[18px] max-[600px]:gap-2">
                    <PlantCard
                        v-for="group in popularGroups.slice(0, 2)"
                        :key="group[0].genus_id"
                        :genus="group[0].genus"
                        :plants="group"
                        @open="viewPlant"
                    />
                </div>
                <p v-else class="text-sm leading-relaxed text-[#788780]">Популярные растения пока не переданы.</p>
            </section>
        </div>
        <StoryFormModal v-if="modalOpen" :key="editing?.id ?? 'new'" :story="editing" @close="closeForm" />
    </AdminLayout>
</template>
