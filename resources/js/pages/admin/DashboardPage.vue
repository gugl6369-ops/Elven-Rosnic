<script setup lang="ts">
import { computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { PlantCard, type Plant } from '@/entities/plant';
import type { Story } from '@/entities/story';
import AdminLayout from '@/widgets/admin/ui/AdminLayout.vue';

const props = withDefaults(defineProps<{
    story?: Story[];
    popularPlants?: Plant[];
    stats?: { users?: number; plants?: number; recipes?: number };
}>(), {
    story: () => [],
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

const openPlant = (plant: Plant): void => router.visit(`/plant/${plant.id}`);
</script>

<template>
    <AdminLayout>
        <div class="admin-dashboard">
            <section class="admin-dashboard__primary">
                <h1>Админ панель</h1>

                <section class="admin-block">
                    <h2>Истории сайта</h2>
                    <div v-if="props.story.length" class="admin-stories">
                        <a
                            v-for="item in props.story"
                            :key="item.id"
                            :href="item.link_url || item.media_url"
                            class="admin-story"
                            :title="item.caption || 'История'"
                        >
                            <img :src="item.media_url" :alt="item.caption || 'История сайта'">
                        </a>
                    </div>
                    <p v-else class="admin-empty-copy">Активных историй пока нет.</p>
                </section>

                <section class="admin-block admin-stats">
                    <h2>Статистика сайта</h2>
                    <div v-if="Object.keys(props.stats).length" class="admin-stat-list">
                        <div v-if="props.stats.users !== undefined" class="admin-stat-row">
                            <span>Зарегистрировано пользователей</span><strong>{{ props.stats.users }}</strong>
                        </div>
                        <div v-if="props.stats.plants !== undefined" class="admin-stat-row">
                            <span>Карточек растений</span><strong>{{ props.stats.plants }}</strong>
                        </div>
                        <div v-if="props.stats.recipes !== undefined" class="admin-stat-row">
                            <span>Рецептов</span><strong>{{ props.stats.recipes }}</strong>
                        </div>
                    </div>
                    <p v-else class="admin-empty-copy">Статистика появится, когда сервер передаст её странице.</p>
                </section>
            </section>

            <section class="admin-dashboard__popular">
                <h2>Популярное на сайте</h2>
                <div v-if="popularGroups.length" class="admin-popular-grid">
                    <PlantCard
                        v-for="group in popularGroups.slice(0, 2)"
                        :key="group[0].genus_id"
                        :genus="group[0].genus"
                        :plants="group"
                        @open="openPlant"
                    />
                </div>
                <p v-else class="admin-empty-copy">Популярные растения пока не переданы.</p>
            </section>
        </div>
    </AdminLayout>
</template>

<style scoped>
.admin-dashboard { display: grid; grid-template-columns: minmax(0, 1fr) minmax(350px, .95fr); gap: clamp(42px, 7vw, 130px); color: #203f39; }
h1 { margin: 0 0 60px; font-size: 30px; font-weight: 500; }
h2 { margin: 0 0 22px; font-size: 19px; font-weight: 500; }
.admin-block { margin-bottom: 76px; }
.admin-dashboard__popular { padding-top: 6px; }
.admin-stories { display: flex; flex-wrap: wrap; gap: 15px; }
.admin-story { display: block; width: 72px; height: 72px; padding: 3px; border: 3px solid #1d433b; border-radius: 50%; overflow: hidden; }
.admin-story img { width: 100%; height: 100%; border-radius: inherit; object-fit: cover; }
.admin-empty-copy { margin: 0; color: #788780; font-size: 14px; line-height: 1.6; }
.admin-stats { max-width: 450px; }
.admin-stat-list { display: grid; gap: 15px; }
.admin-stat-row { display: grid; grid-template-columns: minmax(0, 1fr) 76px; align-items: center; gap: 22px; padding-bottom: 12px; border-bottom: 1px solid #c9d0cd; }
.admin-stat-row span { padding: 8px 16px; border-radius: 18px; background: #064b40; color: white; font-size: 14px; }
.admin-stat-row strong { justify-self: center; padding: 2px 14px; border-radius: 14px; background: #064b40; color: white; font-size: 25px; font-weight: 500; line-height: 1.1; }
.admin-popular-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
.admin-popular-grid :deep(.catalog-card) { width: 100%; }
@media (max-width: 1250px) { .admin-dashboard { grid-template-columns: minmax(0, 1fr) minmax(300px, .8fr); gap: 42px; } }
@media (max-width: 900px) { .admin-dashboard { grid-template-columns: 1fr; gap: 20px; } h1 { margin-bottom: 40px; } .admin-block { margin-bottom: 48px; } .admin-dashboard__popular { padding-top: 0; } }
@media (max-width: 600px) { .admin-popular-grid { gap: 10px; } .admin-stat-row { grid-template-columns: minmax(0, 1fr) 58px; gap: 12px; } .admin-stat-row span { padding: 8px 12px; font-size: 12px; } }
</style>
