<script setup lang="ts">
import { onBeforeUnmount, ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import type { AdminStory } from '@/entities/story/model/types';

const props = defineProps<{ story?: AdminStory | null }>();
const emit = defineEmits<{ close: [] }>();
const localDateTime = (value?: string, offsetHours = 0): string => {
    const date = value ? new Date(value) : new Date(Date.now() + offsetHours * 3600000);
    const local = new Date(date.getTime() - date.getTimezoneOffset() * 60000);
    return local.toISOString().slice(0, 16);
};
const form = useForm({
    media: null as File | null,
    caption: props.story?.caption ?? '',
    link_url: props.story?.link_url ?? '',
    active_from: localDateTime(props.story?.active_from),
    active_until: localDateTime(props.story?.active_until, 24),
    is_active: props.story?.is_active ?? true,
});
const preview = ref<string | null>(props.story?.media_url ?? null);
const chooseMedia = (event: Event): void => {
    const file = (event.target as HTMLInputElement).files?.[0] ?? null;
    if (preview.value?.startsWith('blob:')) URL.revokeObjectURL(preview.value);
    form.media = file;
    preview.value = file ? URL.createObjectURL(file) : props.story?.media_url ?? null;
};
const submit = (): void => {
    const options = { preserveScroll: true, forceFormData: true, onSuccess: () => emit('close') };
    if (props.story) form.transform((data) => ({ ...data, _method: 'put' })).post(`/admin/stories/${props.story.id}`, options);
    else form.post('/admin/stories', options);
};
onBeforeUnmount(() => { if (preview.value?.startsWith('blob:')) URL.revokeObjectURL(preview.value); });
</script>

<template>
    <div class="admin-modal-backdrop" @click.self="emit('close')">
        <section class="admin-modal" role="dialog" aria-modal="true" aria-labelledby="story-form-title">
            <header class="admin-modal__header"><div><p class="admin-eyebrow">Истории</p><h2 id="story-form-title">{{ story ? 'Редактировать историю' : 'Новая история' }}</h2></div><button type="button" class="admin-icon-button" aria-label="Закрыть" @click="emit('close')">×</button></header>
            <form class="admin-form" @submit.prevent="submit">
                <label>Фото или видео {{ story ? '' : '*' }}<input type="file" accept="image/jpeg,image/png,image/webp,video/mp4,video/webm" :required="!story" @change="chooseMedia"><small v-if="form.errors.media">{{ form.errors.media }}</small></label>
                <div v-if="preview" class="admin-media-preview">
                    <video v-if="form.media?.type.startsWith('video/') || story?.media_type === 'video'" :src="preview" controls muted />
                    <img v-else :src="preview" alt="Предпросмотр истории">
                </div>
                <label>Подпись<input v-model="form.caption" maxlength="255"><small v-if="form.errors.caption">{{ form.errors.caption }}</small></label>
                <label>Ссылка<input v-model="form.link_url" type="url" maxlength="2048" placeholder="https://…"><small v-if="form.errors.link_url">{{ form.errors.link_url }}</small></label>
                <div class="admin-date-grid"><label>Показывать с *<input v-model="form.active_from" type="datetime-local" required><small v-if="form.errors.active_from">{{ form.errors.active_from }}</small></label><label>Показывать до *<input v-model="form.active_until" type="datetime-local" required><small v-if="form.errors.active_until">{{ form.errors.active_until }}</small></label></div>
                <label class="admin-checkbox"><input v-model="form.is_active" type="checkbox">История активна</label>
                <footer><button type="button" class="admin-secondary-button" :disabled="form.processing" @click="emit('close')">Отмена</button><button class="admin-add-button" type="submit" :disabled="form.processing">{{ form.processing ? 'Сохранение…' : 'Сохранить' }}</button></footer>
            </form>
        </section>
    </div>
</template>

<style>
.admin-media-preview{height:170px;overflow:hidden;border-radius:16px;background:#f1f5f3}.admin-media-preview img,.admin-media-preview video{width:100%;height:100%;object-fit:contain}.admin-date-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}.admin-checkbox{display:flex!important;align-items:center;gap:9px!important}.admin-checkbox input{width:18px;height:18px;accent-color:#1d6256}
@media(max-width:600px){.admin-date-grid{grid-template-columns:1fr}}
</style>
