<script setup lang="ts">
import { computed, ref } from 'vue';
import { PlantCard, openPlant, type Plant } from '@/entities/plant';
import { deletePlant as requestPlantDelete, getPlantOptions } from '@/features/plant';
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
        const options = await getPlantOptions() as CreateOptions;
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

const openPlantPage = (plant: Plant): void => openPlant(plant.id);

const deletePlant = (plant: Plant): void => {
    if (deletingPlantId.value !== null) return;
    if (!window.confirm(`Удалить растение «${plant.name}»?`)) return;

    deletingPlantId.value = plant.id;
    deleteError.value = '';

    requestPlantDelete(plant.id, {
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
        <section class="grid gap-9 text-[#203f39]">
            <header class="flex items-end justify-between gap-6 max-[600px]:items-start max-[600px]:flex-col">
                <div>
                    <p class="pb-[7px] text-xs font-semibold tracking-[.14em] text-[#78928a] uppercase">Управление каталогом</p>
                    <h1 class="text-3xl font-medium">Карточки растений</h1>
                    <p class="pt-2 text-sm text-[#788780]">Просматривайте карточки и добавляйте растения в каталог.</p>
                </div>
                <button type="button" class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-[14px] bg-[#1d433b] px-5 text-sm text-white transition-colors hover:bg-[#286254] disabled:cursor-wait disabled:opacity-[.65]" :disabled="loadingOptions" @click="openPlantModal()">
                    <span class="text-[22px] leading-none" aria-hidden="true">＋</span>
                    {{ loadingOptions ? 'Загрузка…' : 'Добавить карточку' }}
                </button>
            </header>

            <p v-if="optionsError" class="text-sm text-[#a7262a] [&_button]:pl-2 [&_button]:font-semibold [&_button]:underline" role="alert">
                {{ optionsError }}
                <button type="button" @click="openPlantModal()">Повторить</button>
            </p>
            <p v-if="deleteError" class="text-sm text-[#a7262a]" role="alert">{{ deleteError }}</p>

            <div v-if="plantGroups.length" class="grid grid-cols-4 items-start gap-5 max-[1250px]:grid-cols-3 max-[600px]:grid-cols-2 max-[600px]:gap-3">
                <button type="button" class="relative grid min-h-[420px] place-content-center justify-items-center gap-[18px] overflow-hidden rounded-[22px] border-[3px] border-[#a5a5a5] bg-[#fafafa] text-[#a2a2a2] before:absolute before:-top-[3px] before:left-1/2 before:h-[42px] before:w-[92px] before:-translate-x-1/2 before:bg-[#a5a5a5] before:[clip-path:polygon(0_0,100%_0,50%_100%)] before:content-[''] after:absolute after:right-0 after:bottom-0 after:left-0 after:h-[58px] after:bg-[linear-gradient(90deg,#e1e6e4_0_18%,transparent_18%_82%,#e1e6e4_82%)] after:content-[''] max-[600px]:min-h-[300px] max-[600px]:rounded-[17px] max-[600px]:border-2 [&_strong]:text-lg max-[600px]:[&_strong]:px-[10px] max-[600px]:[&_strong]:text-sm" @click="openPlantModal()">
                    <span class="text-5xl leading-none font-light" aria-hidden="true">＋</span>
                    <strong>Добавить карточку</strong>
                </button>
                <div v-for="group in plantGroups" :key="group[0].genus_id" class="relative min-w-0">
                    <PlantCard
                        :genus="group[0].genus"
                        :plants="group"
                        admin-mode
                        :deleting-plant-id="deletingPlantId"
                        @open="openPlantPage"
                        @edit="openPlantModal"
                        @delete="deletePlant"
                    />
                </div>
            </div>

            <div v-else class="grid min-h-[300px] place-items-center content-center gap-3 rounded-3xl border border-dashed border-[#cbd8d3] p-8 text-center">
                <span class="text-[42px] text-[#9aa9a4]" aria-hidden="true">＋</span>
                <h2 class="text-[21px] font-medium">Карточек пока нет</h2>
                <p class="max-w-[420px] pb-2 text-sm leading-relaxed text-[#788780]">Добавьте растение — оно появится в этом разделе после сохранения.</p>
                <button type="button" class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-[14px] bg-[#1d433b] px-5 text-sm text-white transition-colors hover:bg-[#286254] disabled:cursor-wait disabled:opacity-[.65]" :disabled="loadingOptions" @click="openPlantModal()">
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
