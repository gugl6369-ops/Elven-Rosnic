<script setup lang="ts">
import { ref } from 'vue';
import type { AdminRecipe } from '@/entities/recipe/model/types';
import { deleteRecipe, RecipeFormModal } from '@/features/recipe';
import AdminLayout from '@/widgets/admin/ui/AdminLayout.vue';

const props = withDefaults(defineProps<{ recipes?: AdminRecipe[]; plants?: { id: number; name: string }[]; tags?: Record<string, { id: number; name: string }[]> }>(), { recipes: () => [], plants: () => [], tags: () => ({}) });
const modalOpen = ref(false);
const editing = ref<AdminRecipe | null>(null);
const deletingId = ref<number | null>(null);
const openForm = (recipe: AdminRecipe | null = null): void => { editing.value = recipe; modalOpen.value = true; };
const closeForm = (): void => { modalOpen.value = false; editing.value = null; };
const remove = (recipe: AdminRecipe): void => {
    if (deletingId.value !== null || !window.confirm(`Удалить рецепт «${recipe.name}»?`)) return;
    deletingId.value = recipe.id;
    deleteRecipe(recipe.id, () => { deletingId.value = null; });
};
</script>

<template>
    <AdminLayout>
        <section class="flex flex-col gap-[34px] text-[#203f39]">
            <header class="flex items-end  gap-6">
                <div><p class="pb-[7px] text-xs font-semibold tracking-[.14em] text-[#78928a] uppercase">Управление содержимым</p><h1 class="text-3xl font-medium">Рецепты</h1><p class="pt-2 text-sm text-[#788780]">Создавайте и редактируйте рецепты для каталога.</p></div>
                <button type="button" class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-[14px] bg-[#1d433b] px-5 text-sm text-white transition-colors hover:bg-[#286254] disabled:cursor-wait disabled:opacity-[.65]" @click="openForm()"><span class="text-[22px] leading-none">＋</span>Добавить рецепт</button>
            </header>
            <div v-if="props.recipes.length" class="grid grid-cols-3 gap-[18px] max-[1000px]:grid-cols-2 max-[620px]:grid-cols-1">
                <article v-for="recipe in props.recipes" :key="recipe.id" class="flex min-h-[260px] flex-col justify-between rounded-[20px] border border-[#dfe7e3] bg-white p-5 shadow-[0_8px_22px_#203f3908]">
                    <h2 class="pt-[17px] text-[19px] font-semibold">{{ recipe.name }}</h2><p v-if="recipe.additional" class="pt-[5px] text-[13px] text-[#71827d]">{{ recipe.additional }}</p>
                    <div v-if="recipe.plants?.length" class="flex flex-wrap gap-1.5 pt-2.5"><span v-for="plant in recipe.plants" :key="plant.id" class="rounded-full bg-[#eaf2ef] px-[9px] py-1 text-[11px] text-[#1d6256]">{{ plant.name }}</span></div>
                    <div v-if="recipe.tags?.length" class="flex flex-wrap gap-1.5 pt-2.5"><span v-for="tag in recipe.tags" :key="tag.id" class="rounded-full border border-[#cbd8d3] px-[9px] py-1 text-[11px] text-[#526c64]">{{ tag.name }}</span></div>
                    <p class="line-clamp-3 overflow-hidden py-3 pb-5 text-sm leading-[1.55] text-[#64756f]">{{ recipe.description || recipe.recipe }}</p>
                    <footer class="flex gap-2.5 border-t border-[#edf0ed] pt-2.5 [&_button]:min-h-[38px] [&_button]:rounded-xl [&_button]:border [&_button]:border-[#cbd8d3] [&_button]:bg-white [&_button]:px-[13px] [&_button]:text-[13px] [&_button]:text-[#203f39] [&_button]:disabled:opacity-55 [&_.danger]:border-[#f0d7d7] [&_.danger]:text-[#b52f35]"><button type="button" @click="openForm(recipe)">Редактировать</button><button type="button" class="danger" :disabled="deletingId === recipe.id" @click="remove(recipe)">{{ deletingId === recipe.id ? 'Удаление…' : 'Удалить' }}</button></footer>
                </article>
            </div>
            <div v-else class="grid min-h-[300px] place-items-center content-center gap-3 rounded-3xl border border-dashed border-[#cbd8d3] p-8 text-center"><span class="text-[42px] text-[#9aa9a4]">＋</span><h2 class="text-[21px] font-medium">Рецептов пока нет</h2><p class="max-w-[420px] pb-2 text-sm leading-relaxed text-[#788780]">Добавьте первый рецепт, чтобы он появился в каталоге.</p><button type="button" class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-[14px] bg-[#1d433b] px-5 text-sm text-white transition-colors hover:bg-[#286254] disabled:cursor-wait disabled:opacity-[.65]" @click="openForm()">Добавить рецепт</button></div>
        </section>
        <RecipeFormModal v-if="modalOpen" :key="editing?.id ?? 'new'" :recipe="editing" :plants="props.plants" :tags="props.tags" @close="closeForm" />
    </AdminLayout>
</template>
