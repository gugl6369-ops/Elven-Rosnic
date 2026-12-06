<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import type { AdminStory } from '@/entities/story/model/types';
import StoryFormModal from '@/features/story/ui/StoryFormModal.vue';
import AdminLayout from '@/widgets/admin/ui/AdminLayout.vue';

const props = withDefaults(defineProps<{ stories?: AdminStory[] }>(), { stories: () => [] });
const modalOpen = ref(false);
const editing = ref<AdminStory | null>(null);
const deletingId = ref<number | null>(null);
const openForm = (story: AdminStory | null = null): void => { editing.value = story; modalOpen.value = true; };
const closeForm = (): void => { modalOpen.value = false; editing.value = null; };
const remove = (story: AdminStory): void => {
    if (deletingId.value !== null || !window.confirm('Удалить эту историю?')) return;
    deletingId.value = story.id;
    router.delete(`/admin/stories/${story.id}`, { preserveScroll: true, onFinish: () => { deletingId.value = null; } });
};
const formatDate = (date: string): string => new Intl.DateTimeFormat('ru-RU', { dateStyle: 'medium' }).format(new Date(date));
</script>

<template>
    <AdminLayout>
        <section class="admin-content-page">
            <header class="admin-page-header">
                <div><p class="admin-eyebrow">Управление содержимым</p><h1>Истории</h1><p class="admin-page-description">Публикуйте медиаистории и задавайте период их показа.</p></div>
                <button type="button" class="admin-add-button" @click="openForm()"><span>＋</span>Добавить историю</button>
            </header>
            <div v-if="props.stories.length" class="admin-story-grid">
                <article v-for="story in props.stories" :key="story.id" class="admin-story-card">
                    <div class="admin-story-card__media">
                        <video v-if="story.media_type === 'video'" :src="story.media_url" muted playsinline />
                        <img v-else :src="story.media_url" :alt="story.caption || 'История'">
                        <span class="admin-story-card__status" :class="{ 'is-inactive': !story.is_active }">{{ story.is_active ? 'Активна' : 'Выключена' }}</span>
                    </div>
                    <div class="admin-story-card__body"><h2>{{ story.caption || 'История без подписи' }}</h2><p>{{ formatDate(story.active_from) }} — {{ formatDate(story.active_until) }}</p><small>Автор: {{ story.author?.name || 'Администратор' }}</small>
                        <footer><button type="button" @click="openForm(story)">Редактировать</button><button type="button" class="danger" :disabled="deletingId === story.id" @click="remove(story)">{{ deletingId === story.id ? 'Удаление…' : 'Удалить' }}</button></footer>
                    </div>
                </article>
            </div>
            <div v-else class="admin-empty-state"><span class="admin-empty-state__plus">＋</span><h2>Историй пока нет</h2><p>Добавьте первую историю для главной страницы.</p><button type="button" class="admin-add-button" @click="openForm()">Добавить историю</button></div>
        </section>
        <StoryFormModal v-if="modalOpen" :key="editing?.id ?? 'new'" :story="editing" @close="closeForm" />
    </AdminLayout>
</template>

<style scoped>
.admin-content-page{color:#203f39}.admin-page-header{display:flex;align-items:end;justify-content:space-between;gap:24px;margin-bottom:34px}.admin-eyebrow{margin:0 0 7px;color:#78928a;font-size:12px;font-weight:600;letter-spacing:.14em;text-transform:uppercase}.admin-page-header h1{margin:0;font-size:30px;font-weight:500}.admin-page-description{margin:8px 0 0;color:#788780;font-size:14px}.admin-add-button{display:inline-flex;min-height:46px;align-items:center;justify-content:center;gap:8px;border:0;border-radius:14px;padding:0 20px;background:#1d433b;color:white;font:inherit;font-size:14px;cursor:pointer}.admin-add-button:hover{background:#286254}.admin-add-button span{font-size:22px;line-height:1}.admin-story-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}.admin-story-card{overflow:hidden;border:1px solid #dfe7e3;border-radius:20px;background:#fff;box-shadow:0 8px 22px #203f3908}.admin-story-card__media{position:relative;height:210px;background:#f1f5f3}.admin-story-card__media img,.admin-story-card__media video{width:100%;height:100%;object-fit:cover}.admin-story-card__status{position:absolute;top:12px;right:12px;border-radius:99px;padding:6px 10px;background:#1d6256;color:white;font-size:12px}.admin-story-card__status.is-inactive{background:#788780}.admin-story-card__body{padding:16px}.admin-story-card__body h2{overflow:hidden;margin:0;font-size:17px;font-weight:600;text-overflow:ellipsis;white-space:nowrap}.admin-story-card__body p{margin:8px 0 4px;color:#64756f;font-size:13px}.admin-story-card__body small{color:#8a9b95}.admin-story-card footer{display:flex;gap:10px;margin-top:16px}.admin-story-card footer button{min-height:38px;border:1px solid #cbd8d3;border-radius:12px;padding:0 13px;background:white;color:#203f39;font:inherit;font-size:13px;cursor:pointer}.admin-story-card footer .danger{border-color:#f0d7d7;color:#b52f35}.admin-story-card footer button:disabled{opacity:.55}.admin-empty-state{display:grid;min-height:300px;place-items:center;align-content:center;gap:12px;margin-top:32px;border:1px dashed #cbd8d3;border-radius:24px;padding:32px;text-align:center}.admin-empty-state__plus{color:#9aa9a4;font-size:42px}.admin-empty-state h2{margin:0;font-size:21px;font-weight:500}.admin-empty-state p{margin:0 0 8px;color:#788780;font-size:14px}
@media(max-width:1000px){.admin-story-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:620px){.admin-page-header{align-items:flex-start;flex-direction:column}.admin-story-grid{grid-template-columns:1fr}}
</style>
