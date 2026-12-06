<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AdminLayout from '@/widgets/admin/ui/AdminLayout.vue';

type AdminUser = { id: number; name: string; username: string; email: string; is_admin: boolean };
const props = withDefaults(defineProps<{ users?: AdminUser[] }>(), { users: () => [] });
const changingUserId = ref<number | null>(null);
const roleError = ref('');

const changeRole = (user: AdminUser): void => {
    if (changingUserId.value !== null) return;

    changingUserId.value = user.id;
    roleError.value = '';
    router.post(`/admin/users/${user.id}`, {}, {
        preserveScroll: true,
        onError: () => { roleError.value = 'Не удалось изменить роль пользователя. Попробуйте ещё раз.'; },
        onFinish: () => { changingUserId.value = null; },
    });
};
</script>

<template>
    <AdminLayout>
        <section class="admin-section">
            <p class="admin-eyebrow">Управление аккаунтами</p>
            <h1>Пользователи</h1>
            <p v-if="roleError" class="admin-error" role="alert">{{ roleError }}</p>
            <div v-if="props.users.length" class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Имя</th><th>Логин</th><th>Email</th><th>Роль</th><th>Действие</th></tr></thead>
                    <tbody>
                        <tr v-for="user in props.users" :key="user.id">
                            <td>{{ user.name }}</td><td>@{{ user.username }}</td><td>{{ user.email }}</td>
                            <td>{{ user.is_admin ? 'Администратор' : 'Пользователь' }}</td>
                            <td>
                                <button
                                    type="button"
                                    class="admin-role-button"
                                    :class="{ 'admin-role-button--revoke': user.is_admin }"
                                    :disabled="changingUserId !== null"
                                    @click="changeRole(user)"
                                >
                                    {{ changingUserId === user.id ? 'Сохранение…' : user.is_admin ? 'Снять права' : 'Назначить администратором' }}
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-else class="admin-empty">
                <h2>Список пользователей не передан</h2>
                <p>Когда сервер вернёт список аккаунтов, он появится здесь.</p>
            </div>
        </section>
    </AdminLayout>
</template>

<style scoped>
.admin-section { color: #203f39; }
.admin-eyebrow { margin: 0 0 7px; color: #78928a; font-size: 12px; font-weight: 600; letter-spacing: .14em; text-transform: uppercase; }
h1 { margin: 0; font-size: 30px; font-weight: 500; }
.admin-table-wrap { margin-top: 30px; overflow-x: auto; border: 1px solid #dfe7e3; border-radius: 18px; }
.admin-table { width: 100%; border-collapse: collapse; text-align: left; }
.admin-table th, .admin-table td { padding: 15px 18px; border-bottom: 1px solid #e8eeeb; font-size: 14px; white-space: nowrap; }
.admin-table th { background: #f5f8f6; color: #65766f; font-weight: 600; }
.admin-table tr:last-child td { border-bottom: 0; }
.admin-role-button { min-height: 36px; border: 1px solid #1d6256; border-radius: 11px; padding: 0 12px; background: #eaf2ef; color: #1d6256; font: inherit; font-size: 13px; cursor: pointer; }
.admin-role-button--revoke { border-color: #e5c7c7; background: #fff7f7; color: #a52c31; }
.admin-role-button:disabled { cursor: wait; opacity: .6; }
.admin-error { margin: 18px 0 -12px; color: #a52c31; font-size: 14px; }
.admin-empty { display: grid; min-height: 280px; place-content: center; gap: 8px; margin-top: 30px; border: 1px dashed #cbd8d3; border-radius: 24px; padding: 28px; text-align: center; }
.admin-empty h2 { margin: 0; font-size: 20px; font-weight: 500; }
.admin-empty p { margin: 0; color: #71827d; font-size: 14px; }
</style>
