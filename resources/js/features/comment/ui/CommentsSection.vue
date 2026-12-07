<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import type { PlantComment } from '@/entities/plant';
import { useAuthUser } from '@/entities/user/store/userStore';
import { removeComment } from '../api/commentApi';
import CommentComposer from './CommentComposer.vue';
import CommentReactionButtons from './CommentReactionButtons.vue';

const props = defineProps<{
    comments?: PlantComment[];
    entityType: 'plant' | 'recipe';
    entityId: number;
    sort?: 'newest' | 'oldest';
}>();

const { authUser } = useAuthUser();
const deletedIds = ref(new Set<number>());
const deletingId = ref<number | null>(null);
const deleteError = ref('');
const comments = computed(() => (props.comments ?? []).filter(({ id }) => !deletedIds.value.has(id)));

watch(() => [props.entityType, props.entityId], () => { deletedIds.value = new Set(); });

const commentDate = (value: string) => new Intl.DateTimeFormat('ru-RU', { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(value));
const sortComments = (event: Event) => router.get(`/${props.entityType}/${props.entityId}`, {
    comment_sort: (event.target as HTMLSelectElement).value,
}, { preserveScroll: true });

const deleteComment = (id: number) => {
    if (deletingId.value !== null) return;
    deletingId.value = id;
    deleteError.value = '';
    removeComment(id, {
        preserveScroll: true,
        onSuccess: () => { deletedIds.value = new Set([...deletedIds.value, id]); },
        onError: () => { deleteError.value = 'Не удалось удалить комментарий. Попробуйте ещё раз.'; },
        onFinish: () => { deletingId.value = null; },
    });
};
</script>

<template>
    <section class="rounded-[25px] border border-[#edf0ed] bg-white p-[clamp(21px,3vw,38px)] shadow-[0_8px_26px_rgb(29_64_57_/_3%)] max-[700px]:rounded-[19px]">
        <header class="flex items-center justify-between gap-[18px]">
            <div><p class="text-[11px] font-bold uppercase tracking-[.14em] text-[#8a9892]">Опыт сообщества</p><h2 class="pt-1 text-[clamp(23px,2.3vw,32px)] font-[650] tracking-[-.035em]">Комментарии</h2></div>
            <div class="flex items-center gap-[10px]">
                <label class="sr-only" :for="`comment-sort-${entityType}-${entityId}`">Сортировка комментариев</label>
                <select :id="`comment-sort-${entityType}-${entityId}`" class="max-w-[180px] rounded-full border border-[#dfe8e3] bg-white px-3 py-[9px] text-xs text-[#315d50]" :value="sort ?? 'newest'" @change="sortComments">
                    <option value="newest">Сначала новые</option><option value="oldest">Сначала старые</option>
                </select>
                <span class="grid size-[38px] place-items-center rounded-full bg-[#eef4f0] text-[13px] text-[#456a60]">{{ comments.length }}</span>
            </div>
        </header>
        <article v-for="comment in comments" :key="comment.id" class="flex gap-3 border-b border-[#edf0ed] py-[19px]">
            <span class="grid size-[38px] shrink-0 place-items-center rounded-full bg-[#4a7568] text-white">{{ (comment.user?.name || comment.user?.username || 'С').slice(0, 1) }}</span>
            <div class="min-w-0 flex-1">
                <div class="flex items-start justify-between gap-3">
                    <h3 class="pb-[6px] text-[13px] font-[650]">{{ comment.user?.name || comment.user?.username || 'Садовод' }} <small class="text-[10px] font-normal text-[#9aa49f]">· {{ commentDate(comment.created_at) }}</small></h3>
                    <button v-if="authUser && comment.user?.id === authUser.id" type="button" class="shrink-0 text-[11px] text-[#8c514a] hover:text-[#bd4038] hover:underline disabled:opacity-50" :disabled="deletingId !== null" @click="deleteComment(comment.id)">{{ deletingId === comment.id ? 'Удаление…' : 'Удалить' }}</button>
                </div>
                <p class="text-[13px] leading-[1.6] text-[#62726c]">{{ comment.content }}</p>
                <CommentReactionButtons class="pt-[9px]" :comment="comment" />
            </div>
        </article>
        <p v-if="deleteError" class="py-2 text-xs text-[#a63d37]" role="alert">{{ deleteError }}</p>
        <p v-if="!comments.length" class="py-5 text-sm text-[#73827d]">Комментариев пока нет.</p>
        <CommentComposer :entity-type="entityType" :entity-id="entityId" />
    </section>
</template>
