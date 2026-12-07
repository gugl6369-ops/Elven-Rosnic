<script setup lang="ts">
import { sendComment } from '../api/commentApi';
import { ref } from 'vue';
import { AppIcon } from '@/shared/ui';

const props = defineProps<{
    entityType: 'plant' | 'recipe';
    entityId: number;
}>();

const emit = defineEmits<{
    sent: [content: string];
}>();

const content = ref('');
const processing = ref(false);
const errorMessage = ref('');

const submit = (): void => {
    const text = content.value.trim();

    if (text.length < 3 || text.length > 255 || processing.value) {
        return;
    }

    processing.value = true;
    errorMessage.value = '';

    sendComment({
        entity_type: props.entityType,
        entity_id: props.entityId,
        content: text,
    }, {
        preserveScroll: true,
        onSuccess: () => {
            emit('sent', text);
            content.value = '';
        },
        onError: (errors) => {
            const first = Object.values(errors)[0];
            errorMessage.value = typeof first === 'string' ? first : 'Не удалось отправить комментарий.';
        },
        onFinish: () => { processing.value = false; },
    });
};
</script>

<template>
    <div class="pt-[17px]">
        <form class="flex items-center gap-2 px-4 py-1.5 pr-[7px] rounded-full border border-[#e7ece8] bg-[#fbfcfb]" @submit.prevent="submit">
            <label class="sr-only" :for="`comment-${entityType}-${entityId}`">
                Оставить комментарий
            </label>
            <input
                :id="`comment-${entityType}-${entityId}`"
                v-model="content"
                type="text"
                placeholder="Оставьте комментарий..."
                class="w-full min-w-0 border-0 outline-none text-[#1d4039] text-[13px] bg-transparent"
                minlength="3"
                maxlength="255"
                required
                :disabled="processing"
            />
            <button
                type="submit"
                class="grid size-10 shrink-0 place-items-center rounded-full text-white bg-[#1d4039]"
                aria-label="Отправить комментарий"
                :disabled="processing || content.trim().length < 3"
            >
                <AppIcon v-if="!processing" name="telegram" tone="white" />
                <span v-else class="text-xs">…</span>
            </button>
        </form>
        <p v-if="errorMessage" class="pt-2 text-sm text-red-700" role="alert">
            {{ errorMessage }}
        </p>
    </div>
</template>
