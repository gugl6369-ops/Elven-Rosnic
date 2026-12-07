<script setup lang="ts">
import { onBeforeUnmount, ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import type { AdminStory } from '@/entities/story/model/types';
import { createStory, updateStory } from '../api/adminStoryApi';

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
    if (props.story) updateStory(props.story.id, form, options);
    else createStory(form, options);
};
onBeforeUnmount(() => { if (preview.value?.startsWith('blob:')) URL.revokeObjectURL(preview.value); });
</script>

<template>
    <div class="fixed inset-0 z-[60] grid place-items-center p-[18px] bg-[#10251f]/[.53] backdrop-blur-sm" @click.self="emit('close')">
        <section class="w-[min(100%,700px)] max-h-[90dvh] overflow-auto p-[26px] rounded-3xl text-[#203f39] bg-white shadow-[0_24px_70px_#10251f30] max-[600px]:p-5 max-[600px]:rounded-[20px]" role="dialog" aria-modal="true" aria-labelledby="story-form-title">
            <header class="flex items-start justify-between gap-[18px] pb-[22px]"><div><p class="text-[#8a9892] text-[11px] font-bold tracking-[.14em] uppercase">Истории</p><h2 id="story-form-title" class="text-[25px] font-semibold">{{ story ? 'Редактировать историю' : 'Новая история' }}</h2></div><button type="button" class="size-[38px] rounded-full border-0 text-[#203f39] text-[25px] bg-[#eef3f1] cursor-pointer" aria-label="Закрыть" @click="emit('close')">×</button></header>
            <form class="grid gap-[15px] [&_label]:grid [&_label]:gap-[7px] [&_label]:text-sm [&_label]:font-semibold [&_input]:w-full [&_input]:rounded-[13px] [&_input]:border [&_input]:border-[#cbd8d3] [&_input]:px-[14px] [&_input]:py-3 [&_input]:text-[#203f39] [&_input]:font-normal [&_input]:outline-none [&_input:focus]:border-[#1d6256] [&_input:focus]:shadow-[0_0_0_3px_#1d62561a] [&_textarea]:w-full [&_textarea]:resize-y [&_textarea]:rounded-[13px] [&_textarea]:border [&_textarea]:border-[#cbd8d3] [&_textarea]:px-[14px] [&_textarea]:py-3 [&_textarea]:text-[#203f39] [&_textarea]:font-normal [&_textarea]:outline-none [&_textarea:focus]:border-[#1d6256] [&_textarea:focus]:shadow-[0_0_0_3px_#1d62561a] [&_small]:text-[#b52f35] [&_small]:font-normal" @submit.prevent="submit">
                <label>Фото или видео {{ story ? '' : '*' }}<input type="file" accept="image/jpeg,image/png,image/webp,video/mp4,video/webm" :required="!story" @change="chooseMedia"><small v-if="form.errors.media">{{ form.errors.media }}</small></label>
                <div v-if="preview" class="h-[170px] overflow-hidden rounded-2xl bg-[#f1f5f3] [&_img]:h-full [&_img]:w-full [&_img]:object-contain [&_video]:h-full [&_video]:w-full [&_video]:object-contain">
                    <video v-if="form.media?.type.startsWith('video/') || story?.media_type === 'video'" :src="preview" controls muted />
                    <img v-else :src="preview" alt="Предпросмотр истории">
                </div>
                <label>Подпись<input v-model="form.caption" maxlength="255"><small v-if="form.errors.caption">{{ form.errors.caption }}</small></label>
                <label>Ссылка<input v-model="form.link_url" type="url" maxlength="2048" placeholder="https://…"><small v-if="form.errors.link_url">{{ form.errors.link_url }}</small></label>
                <div class="grid grid-cols-2 gap-3 max-[600px]:grid-cols-1"><label>Показывать с *<input v-model="form.active_from" type="datetime-local" required><small v-if="form.errors.active_from">{{ form.errors.active_from }}</small></label><label>Показывать до *<input v-model="form.active_until" type="datetime-local" required><small v-if="form.errors.active_until">{{ form.errors.active_until }}</small></label></div>
                <label class="!flex !items-center !gap-[9px]"><input v-model="form.is_active" class="!h-[18px] !w-[18px] !p-0 accent-[#1d6256]" type="checkbox">История активна</label>
                <footer class="flex justify-end gap-[10px] pt-[10px] max-[600px]:flex-col-reverse [&>button]:min-h-11 [&>button]:px-[18px] [&>button]:rounded-[14px] [&>button]:cursor-pointer [&>button]:disabled:opacity-60 max-[600px]:[&>button]:w-full"><button type="button" class="border border-[#cbd8d3] text-[#203f39] bg-white" :disabled="form.processing" @click="emit('close')">Отмена</button><button class="border border-[#1d6256] text-white bg-[#1d6256] disabled:opacity-60" type="submit" :disabled="form.processing">{{ form.processing ? 'Сохранение…' : 'Сохранить' }}</button></footer>
            </form>
        </section>
    </div>
</template>
