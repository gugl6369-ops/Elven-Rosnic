<script setup lang="ts">
import { router } from '@inertiajs/vue3';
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

    router.post('/comment', {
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
            const firstError = Object.values(errors)[0];
            errorMessage.value = typeof firstError === 'string'
                ? firstError
                : 'Не удалось отправить комментарий.';
        },
        onFinish: () => {
            processing.value = false;
        },
    });
};
</script>

<template>
    <div>
        <form class="plant-comment-form" @submit.prevent="submit">
            <label class="sr-only" :for="`comment-${entityType}-${entityId}`">
                Оставить комментарий
            </label>
            <input
                :id="`comment-${entityType}-${entityId}`"
                v-model="content"
                type="text"
                placeholder="Оставьте комментарий..."
                minlength="3"
                maxlength="255"
                required
                :disabled="processing"
            />
            <button
                type="submit"
                aria-label="Отправить комментарий"
                :disabled="processing || content.trim().length < 3"
            >
                <AppIcon v-if="!processing" name="telegram" />
                <span v-else class="text-xs">…</span>
            </button>
        </form>
        <p v-if="errorMessage" class="mt-2 text-sm text-red-700" role="alert">
            {{ errorMessage }}
        </p>
    </div>
</template>
