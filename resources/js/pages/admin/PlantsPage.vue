<script setup lang="ts">
import { computed, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { PlantCard, type Plant } from '@/entities/plant';
import { CreatePlantModal } from '@/features/plant';
import AdminLayout from '@/widgets/admin/ui/AdminLayout.vue';

type CreateOptions = {
    genus: { id: number; name: string; subname?: string }[];
    tags: Record<string, { id: number; name: string }[]>;
};

type AdminPageProps = {
    plants?: Plant[];
};

const props = withDefaults(defineProps<AdminPageProps>(), {
    plants: () => [],
});
const createOptions = ref<CreateOptions | null>(null);
const isModalOpen = ref(false);
const editingPlant = ref<Plant | null>(null);
const loadingOptions = ref(false);
const optionsError = ref('');
const deletingPlantId = ref<number | null>(null);
const deleteError = ref('');

const plantGroups = computed(() => {
    const groups = new Map<number, Plant[]>();
    for (const plant of props.plants) {
        const group = groups.get(plant.genus_id) ?? [];
        group.push(plant);
        groups.set(plant.genus_id, group);
    }
    return [...groups.values()];
});

const openPlantModal = async (plant: Plant | null = null): Promise<void> => {
    if (loadingOptions.value) return;

    editingPlant.value = plant;
    optionsError.value = '';

    if (createOptions.value) {
        isModalOpen.value = true;
        return;
    }

    loadingOptions.value = true;
    try {
        const response = await fetch('/admin/plants/create-options', {
            headers: { Accept: 'application/json' },
            credentials: 'same-origin',
        });

        if (!response.ok) throw new Error('Options request failed');

        const options = await response.json() as CreateOptions;
        if (!Array.isArray(options.genus) || typeof options.tags !== 'object' || options.tags === null) {
            throw new Error('Invalid options response');
        }

        createOptions.value = options;
        isModalOpen.value = true;
    } catch {
        editingPlant.value = null;
        optionsError.value = 'Не удалось загрузить варианты для формы. Попробуйте ещё раз.';
    } finally {
        loadingOptions.value = false;
    }
};

const closePlantModal = (): void => {
    isModalOpen.value = false;
    editingPlant.value = null;
};

const openPlant = (plant: Plant): void => router.visit(`/plant/${plant.id}`);

const deletePlant = (plant: Plant): void => {
    if (deletingPlantId.value !== null) return;
    if (!window.confirm(`Удалить растение «${plant.name}»?`)) return;

    deletingPlantId.value = plant.id;
    deleteError.value = '';

    router.delete('/admin/plants', {
        data: { plant: plant.id },
        preserveScroll: true,
        onError: () => {
            deleteError.value = 'Не удалось удалить растение. Попробуйте ещё раз.';
        },
        onFinish: () => {
            deletingPlantId.value = null;
        },
    });
};
</script>

<template>
    <AdminLayout>
        <section class="admin-plants">
            <header class="admin-page-header">
                <div>
                    <p class="admin-eyebrow">Управление каталогом</p>
                    <h1>Карточки растений</h1>
                    <p class="admin-page-description">Просматривайте карточки и добавляйте растения в каталог.</p>
                </div>
                <button type="button" class="admin-add-button" :disabled="loadingOptions" @click="openPlantModal()">
                    <span aria-hidden="true">＋</span>
                    {{ loadingOptions ? 'Загрузка…' : 'Добавить карточку' }}
                </button>
            </header>

            <p v-if="optionsError" class="admin-error" role="alert">
                {{ optionsError }}
                <button type="button" @click="openPlantModal()">Повторить</button>
            </p>
            <p v-if="deleteError" class="admin-error" role="alert">{{ deleteError }}</p>

            <div v-if="plantGroups.length" class="admin-plant-grid">
                <button type="button" class="admin-add-tile" @click="openPlantModal()">
                    <span class="admin-add-tile__plus" aria-hidden="true">＋</span>
                    <strong>Добавить карточку</strong>
                </button>
                <div v-for="group in plantGroups" :key="group[0].genus_id" class="admin-plant-card">
                    <PlantCard
                        :genus="group[0].genus"
                        :plants="group"
                        admin-mode
                        :deleting-plant-id="deletingPlantId"
                        @open="openPlant"
                        @edit="openPlantModal"
                        @delete="deletePlant"
                    />
                </div>
            </div>

            <div v-else class="admin-empty-state">
                <span class="admin-empty-state__plus" aria-hidden="true">＋</span>
                <h2>Карточек пока нет</h2>
                <p>Добавьте растение — оно появится в этом разделе после сохранения.</p>
                <button type="button" class="admin-add-button" :disabled="loadingOptions" @click="openPlantModal()">
                    {{ loadingOptions ? 'Загрузка…' : 'Добавить карточку' }}
                </button>
            </div>
        </section>

        <CreatePlantModal
            v-if="isModalOpen && createOptions"
            :genera="createOptions.genus"
            :tags="createOptions.tags"
            :plant="editingPlant"
            @close="closePlantModal"
        />
    </AdminLayout>
</template>

<style scoped>
.admin-plants { color: #203f39; }
.admin-page-header { display: flex; align-items: end; justify-content: space-between; gap: 24px; margin-bottom: 36px; }
.admin-eyebrow { margin: 0 0 7px; color: #78928a; font-size: 12px; font-weight: 600; letter-spacing: .14em; text-transform: uppercase; }
h1 { margin: 0; font-size: 30px; font-weight: 500; }
.admin-page-description { margin: 8px 0 0; color: #788780; font-size: 14px; }
.admin-add-button { display: inline-flex; min-height: 46px; align-items: center; justify-content: center; gap: 8px; border: 0; border-radius: 14px; padding: 0 20px; background: #1d433b; color: white; font: inherit; font-size: 14px; cursor: pointer; transition: background .18s ease; }
.admin-add-button:hover { background: #286254; }
.admin-add-button:disabled { cursor: wait; opacity: .65; }
.admin-add-button span { font-size: 22px; line-height: 1; }
.admin-error { margin: -16px 0 22px; color: #a7262a; font-size: 14px; }
.admin-error button { margin-left: 8px; border: 0; background: none; color: inherit; font-weight: 600; text-decoration: underline; cursor: pointer; }
.admin-plant-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px; align-items: start; }
.admin-plant-card { position: relative; min-width: 0; }
.admin-plant-card :deep(.catalog-card) { width: 100%; }
.admin-add-tile { position: relative; display: grid; min-height: 420px; place-items: center; align-content: center; gap: 18px; overflow: hidden; border: 3px solid #a5a5a5; border-radius: 22px; background: #fafafa; color: #a2a2a2; cursor: pointer; }
.admin-add-tile::before { position: absolute; top: -3px; left: 50%; width: 92px; height: 42px; background: #a5a5a5; clip-path: polygon(0 0, 100% 0, 50% 100%); content: ''; transform: translateX(-50%); }
.admin-add-tile::after { position: absolute; right: 0; bottom: 0; left: 0; height: 58px; background: linear-gradient(90deg, #e1e6e4 0 18%, transparent 18% 82%, #e1e6e4 82%); content: ''; }
.admin-add-tile__plus { font-size: 48px; font-weight: 300; line-height: 1; }
.admin-add-tile strong { font-size: 18px; }
.admin-empty-state { display: grid; min-height: 300px; place-items: center; align-content: center; gap: 12px; margin-top: 32px; border: 1px dashed #cbd8d3; border-radius: 24px; padding: 32px; text-align: center; }
.admin-empty-state h2 { margin: 0; font-size: 21px; font-weight: 500; }
.admin-empty-state p { max-width: 420px; margin: 0 0 8px; color: #788780; font-size: 14px; line-height: 1.6; }
.admin-empty-state__plus { color: #9aa9a4; font-size: 42px; font-weight: 300; }
@media (max-width: 1250px) { .admin-plant-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@media (max-width: 600px) {
    .admin-page-header { align-items: start; flex-direction: column; }
    .admin-plant-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
    .admin-add-tile { min-height: 300px; border-width: 2px; border-radius: 17px; }
    .admin-add-tile strong { padding: 0 10px; font-size: 14px; }
}
</style>
