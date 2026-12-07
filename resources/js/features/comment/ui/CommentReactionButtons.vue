<script setup lang="ts">
import { ref } from 'vue';
import type { PlantComment } from '@/entities/plant';
import { useAuthUser } from '@/entities/user/store/userStore';
import { sendReaction } from '../api/commentApi';
import reactionIcon from '@/assets/incons/array-like.svg';

const props = defineProps<{ comment: PlantComment }>();
const { authUser } = useAuthUser();
const processing = ref(false);
const error = ref('');
const selected = ref<'like' | 'dislike' | null | undefined>(undefined);
const counts = ref<{ like: number; dislike: number } | null>(null);
const reaction = () => selected.value !== undefined ? selected.value : props.comment.user_reaction ?? null;
const count = (type: 'like' | 'dislike') => counts.value?.[type] ?? props.comment.reaction_counts?.[type] ?? 0;

const toggle = (type: 'like' | 'dislike') => {
    if (!authUser.value || processing.value) return;
    const previous = reaction();
    const oldCounts = { like: count('like'), dislike: count('dislike') };
    const next = previous === type ? null : type;
    const nextCounts = { ...oldCounts };
    if (previous) nextCounts[previous] = Math.max(0, nextCounts[previous] - 1);
    if (next) nextCounts[next]++;
    selected.value = next;
    counts.value = nextCounts;
    processing.value = true;
    error.value = '';

    sendReaction({ comment_id: props.comment.id, reaction_type: type }, {
        preserveScroll: true,
        onError: (errors) => {
            error.value = Object.values(errors).find((value): value is string => typeof value === 'string') ?? 'Не удалось сохранить реакцию.';
            selected.value = previous;
            counts.value = oldCounts;
        },
        onFinish: () => { processing.value = false; },
    });
};
</script>

<template>
    <div class="grid justify-items-end gap-1">
        <div class="flex justify-end gap-3" aria-label="Реакции">
            <button type="button" class="inline-flex cursor-pointer items-center gap-1 text-[11px] text-[#83938c] disabled:cursor-not-allowed disabled:opacity-60" :class="reaction() === 'like' && 'font-bold text-[#39834f]'" :aria-pressed="reaction() === 'like'" :disabled="!authUser || processing" @click="toggle('like')"><span class="h-4 w-[9px] bg-current [mask-repeat:no-repeat] [mask-position:center] [mask-size:contain] [-webkit-mask-repeat:no-repeat] [-webkit-mask-position:center] [-webkit-mask-size:contain]" :style="{ maskImage: `url(${reactionIcon})`, WebkitMaskImage: `url(${reactionIcon})` }" />{{ count('like') }}</button>
            <button type="button" class="inline-flex cursor-pointer items-center gap-1 text-[11px] text-[#83938c] disabled:cursor-not-allowed disabled:opacity-60" :class="reaction() === 'dislike' && 'font-bold text-[#cc3e43]'" :aria-pressed="reaction() === 'dislike'" :disabled="!authUser || processing" @click="toggle('dislike')"><span class="h-4 w-[9px] rotate-180 bg-current [mask-repeat:no-repeat] [mask-position:center] [mask-size:contain] [-webkit-mask-repeat:no-repeat] [-webkit-mask-position:center] [-webkit-mask-size:contain]" :style="{ maskImage: `url(${reactionIcon})`, WebkitMaskImage: `url(${reactionIcon})` }" />{{ count('dislike') }}</button>
        </div>
        <p v-if="error" class="text-[10px] text-[#a63d37]" role="alert">{{ error }}</p>
    </div>
</template>
