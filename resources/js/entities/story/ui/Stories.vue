<script setup lang="ts">
import type { Story } from '@/entities/story/model/types';

withDefaults(defineProps<{
    story?: Story[];
}>(), {
    story: () => [],
});

defineEmits<{
    open: [id: number];
}>();
</script>

<template>
    <section>
        <h2 class="text-sm text-[#6d7c77]">Новости Эльфийского росника</h2>
        <ul class="mt-3 flex gap-3 overflow-x-auto pb-1">
            <li v-for="item in story" :key="item.id" class="shrink-0">
                <button
                    type="button"
                    class="block h-14 w-14 overflow-hidden rounded-full border-[3px] border-[#2f6b4f] bg-[#e7f0ea]"
                    :title="item.caption || undefined"
                    :aria-label="item.caption || 'История'"
                    @click="$emit('open', item.id)"
                >
                    <video
                        v-if="item.media_type === 'video'"
                        :src="item.media_url"
                        class="h-full w-full object-cover"
                        muted
                    />
                    <img
                        v-else
                        :src="item.media_url"
                        alt=""
                        class="h-full w-full object-cover"
                    />
                </button>
            </li>
        </ul>
    </section>
</template>
