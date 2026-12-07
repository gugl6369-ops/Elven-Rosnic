<script setup lang="ts">
import { ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { changeUserRole, toggleUserBlock } from '@/features/user-management';
import AdminLayout from '@/widgets/admin/ui/AdminLayout.vue';

type AdminUser = { id: number; name: string; username: string; email: string; is_admin: boolean; is_blocked: boolean };
const props = withDefaults(defineProps<{ users?: AdminUser[] }>(), { users: () => [] });
const changingUserId = ref<number | null>(null);
const blockingUserId = ref<number | null>(null);
const actionError = ref('');
const page = usePage();
const currentUserId = (page.props.auth as { user?: { id: number } | null }).user?.id;

const changeRole = (user: AdminUser): void => {
    if (changingUserId.value !== null) return;

    changingUserId.value = user.id;
    actionError.value = '';
    changeUserRole(user.id, {
        preserveScroll: true,
        onError: () => { actionError.value = 'Не удалось изменить роль пользователя. Проверьте ограничения и попробуйте ещё раз.'; },
        onFinish: () => { changingUserId.value = null; },
    });
};

const toggleBlock = (user: AdminUser): void => {
    if (blockingUserId.value !== null || changingUserId.value !== null || user.id === currentUserId) return;

    blockingUserId.value = user.id;
    actionError.value = '';
    toggleUserBlock(user.id, {
        preserveScroll: true,
        onError: () => { actionError.value = 'Не удалось изменить блокировку пользователя. Попробуйте ещё раз.'; },
        onFinish: () => { blockingUserId.value = null; },
    });
};
</script>

<template>
    <AdminLayout>
        <section class="flex flex-col gap-2 text-[#203f39]">
            <p class="pb-[7px] text-xs font-semibold text-[#78928a] uppercase">Управление аккаунтами</p>
            <h1 class="text-[30px] font-medium">Пользователи</h1>
            <p v-if="actionError" class="pt-[18px] text-sm text-[#a52c31]" role="alert">{{ actionError }}</p>
            <div v-if="props.users.length" class="rounded-[18px] border border-[#dfe7e3] pt-[30px]">
                <table class="w-full border-collapse text-left [&_th]:bg-[#f5f8f6] [&_th]:font-semibold [&_th]:text-[#65766f]  [&_th]:border-b [&_th]:border-[#e8eeeb] [&_th]:px-[18px] [&_th]:py-[15px] [&_th]:text-sm [&_td]:whitespace-nowrap [&_td]:border-b [&_td]:border-[#e8eeeb] [&_td]:px-[18px] [&_td]:py-[15px] [&_td]:text-sm [&_tbody_tr:last-child_td]:border-b-0">
                    <thead><tr><th>Имя</th><th>Логин</th><th>Email</th><th>Роль</th><th>Доступ</th><th>Действия</th></tr></thead>
                    <tbody>
                        <tr v-for="user in props.users" :key="user.id">
                            <td>{{ user.name }}</td><td>@{{ user.username }}</td><td>{{ user.email }}</td>
                            <td>{{ user.is_admin ? 'Администратор' : 'Пользователь' }}</td>
                            <td :class="user.is_blocked ? 'text-[#a52c31]' : 'text-[#1d6256]'">{{ user.is_blocked ? 'Заблокирован' : 'Активен' }}</td>
                            <td>
                                <div class="flex gap-2">
                                    <button type="button" class="min-h-9 rounded-[11px] border border-[#1d6256] bg-[#eaf2ef] px-3 text-[13px] text-[#1d6256] disabled:cursor-not-allowed disabled:opacity-50" :class="user.is_admin ? 'border-[#e5c7c7] bg-[#fff7f7] text-[#a52c31]' : ''" :disabled="changingUserId !== null || blockingUserId !== null || user.is_blocked" @click="changeRole(user)">
                                        {{ changingUserId === user.id ? 'Сохранение…' : user.is_admin ? 'Снять права' : 'Назначить администратором' }}
                                    </button>
                                    <button type="button" class="min-h-9 rounded-[11px] border border-[#e5c7c7] bg-[#fff7f7] px-3 text-[13px] text-[#a52c31] disabled:cursor-not-allowed disabled:opacity-50" :class="user.is_blocked ? 'border-[#1d6256] bg-[#eaf2ef] text-[#1d6256]' : ''" :disabled="user.id === currentUserId || changingUserId !== null || blockingUserId !== null" :title="user.id === currentUserId ? 'Нельзя заблокировать себя' : undefined" @click="toggleBlock(user)">
                                        {{ blockingUserId === user.id ? 'Сохраняем…' : user.is_blocked ? 'Разблокировать' : 'Заблокировать' }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-else class="grid min-h-[280px] place-content-center gap-2 rounded-3xl border border-dashed border-[#cbd8d3] p-7 text-center">
                <p class="text-sm text-[#71827d]">Пользователей не обнаружено</p>
            </div>
        </section>
    </AdminLayout>
</template>
