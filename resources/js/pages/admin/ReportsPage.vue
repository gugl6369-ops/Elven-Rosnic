<script setup lang="ts">
import AdminLayout from '@/widgets/admin/ui/AdminLayout.vue';

withDefaults(defineProps<{ reports?: { id: number; description: string; created_at?: string }[] }>(), {
    reports: () => [],
});
</script>

<template>
    <AdminLayout>
        <section class="admin-section">
            <p class="admin-eyebrow">Обратная связь</p>
            <h1>Жалобы</h1>
            <div v-if="reports.length" class="admin-reports">
                <article v-for="report in reports" :key="report.id" class="admin-report">
                    <p>{{ report.description }}</p>
                    <time v-if="report.created_at">{{ report.created_at }}</time>
                </article>
            </div>
            <div v-else class="admin-empty">
                <h2>Жалобы не переданы</h2>
                <p>Когда сервер вернёт жалобы, они появятся здесь.</p>
            </div>
        </section>
    </AdminLayout>
</template>

<style scoped>
.admin-section { color: #203f39; }
.admin-eyebrow { margin: 0 0 7px; color: #78928a; font-size: 12px; font-weight: 600; letter-spacing: .14em; text-transform: uppercase; }
h1 { margin: 0; font-size: 30px; font-weight: 500; }
.admin-reports { display: grid; gap: 12px; margin-top: 30px; }
.admin-report { padding: 18px; border: 1px solid #ead4d4; border-radius: 16px; }
.admin-report p { margin: 0; }
.admin-report time { display: block; margin-top: 8px; color: #71827d; font-size: 12px; }
.admin-empty { display: grid; min-height: 280px; place-content: center; gap: 8px; margin-top: 30px; border: 1px dashed #cbd8d3; border-radius: 24px; padding: 28px; text-align: center; }
.admin-empty h2 { margin: 0; font-size: 20px; font-weight: 500; }
.admin-empty p { margin: 0; color: #71827d; font-size: 14px; }
</style>
