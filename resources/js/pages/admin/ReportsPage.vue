<script setup lang="ts">
import AdminLayout from '@/widgets/admin/ui/AdminLayout.vue';

withDefaults(defineProps<{ reports?: { id: number; description: string; created_at?: string }[] }>(), {
    reports: () => [],
});
</script>

<template>
    <AdminLayout>
        <section class="grid gap-2 text-[#203f39]">
            <p class="pb-[7px] text-xs font-semibold tracking-[.14em] text-[#78928a] uppercase">Обратная связь</p>
            <h1 class="text-[30px] font-medium">Жалобы</h1>
            <div v-if="reports.length" class="grid gap-3 pt-[30px]">
                <article v-for="report in reports" :key="report.id" class="rounded-2xl border border-[#ead4d4] p-[18px] [&_time]:block [&_time]:pt-2 [&_time]:text-xs [&_time]:text-[#71827d]">
                    <p>{{ report.description }}</p>
                    <time v-if="report.created_at">{{ report.created_at }}</time>
                </article>
            </div>
            <div v-else class="grid min-h-[280px] place-content-center gap-2 rounded-3xl border border-dashed border-[#cbd8d3] p-7 text-center">
                <h2 class="text-xl font-medium">Жалобы не переданы</h2>
                <p class="text-sm text-[#71827d]">Когда сервер вернёт жалобы, они появятся здесь.</p>
            </div>
        </section>
    </AdminLayout>
</template>
