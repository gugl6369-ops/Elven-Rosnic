<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import type { AdminRecipe } from '@/entities/recipe/model/types';
import RecipeFormModal from '@/features/recipe/ui/RecipeFormModal.vue';
import AdminLayout from '@/widgets/admin/ui/AdminLayout.vue';

const props = withDefaults(defineProps<{ recipes?: AdminRecipe[]; plants?: { id: number; name: string }[] }>(), { recipes: () => [], plants: () => [] });
const modalOpen = ref(false);
const editing = ref<AdminRecipe | null>(null);
const deletingId = ref<number | null>(null);
const openForm = (recipe: AdminRecipe | null = null): void => { editing.value = recipe; modalOpen.value = true; };
const closeForm = (): void => { modalOpen.value = false; editing.value = null; };
const remove = (recipe: AdminRecipe): void => {
    if (deletingId.value !== null || !window.confirm(`Удалить рецепт «${recipe.name}»?`)) return;
    deletingId.value = recipe.id;
    router.delete(`/admin/recipes/${recipe.id}`, { preserveScroll: true, onFinish: () => { deletingId.value = null; } });
};
</script>

<template>
    <AdminLayout>
        <section class="admin-content-page">
            <header class="admin-page-header">
                <div><p class="admin-eyebrow">Управление содержимым</p><h1>Рецепты</h1><p class="admin-page-description">Создавайте и редактируйте рецепты для каталога.</p></div>
                <button type="button" class="admin-add-button" @click="openForm()"><span>＋</span>Добавить рецепт</button>
            </header>
            <div v-if="props.recipes.length" class="admin-content-grid">
                <article v-for="recipe in props.recipes" :key="recipe.id" class="admin-content-card">
                    <div class="admin-content-card__top"><span class="admin-content-card__symbol" aria-hidden="true">✿</span><span class="admin-content-card__id">#{{ recipe.id }}</span></div>
                    <h2>{{ recipe.name }}</h2><p v-if="recipe.additional" class="admin-content-card__subtitle">{{ recipe.additional }}</p>
                    <div v-if="recipe.plants?.length" class="admin-recipe-plants"><span v-for="plant in recipe.plants" :key="plant.id">{{ plant.name }}</span></div>
                    <p class="admin-content-card__copy">{{ recipe.description || recipe.recipe }}</p>
                    <footer><button type="button" @click="openForm(recipe)">Редактировать</button><button type="button" class="danger" :disabled="deletingId === recipe.id" @click="remove(recipe)">{{ deletingId === recipe.id ? 'Удаление…' : 'Удалить' }}</button></footer>
                </article>
            </div>
            <div v-else class="admin-empty-state"><span class="admin-empty-state__plus">＋</span><h2>Рецептов пока нет</h2><p>Добавьте первый рецепт, чтобы он появился в каталоге.</p><button type="button" class="admin-add-button" @click="openForm()">Добавить рецепт</button></div>
        </section>
        <RecipeFormModal v-if="modalOpen" :key="editing?.id ?? 'new'" :recipe="editing" :plants="props.plants" @close="closeForm" />
    </AdminLayout>
</template>

<style scoped>
.admin-content-page{color:#203f39}.admin-page-header{display:flex;align-items:end;justify-content:space-between;gap:24px;margin-bottom:34px}.admin-eyebrow{margin:0 0 7px;color:#78928a;font-size:12px;font-weight:600;letter-spacing:.14em;text-transform:uppercase}.admin-page-header h1{margin:0;font-size:30px;font-weight:500}.admin-page-description{margin:8px 0 0;color:#788780;font-size:14px}.admin-add-button{display:inline-flex;min-height:46px;align-items:center;justify-content:center;gap:8px;border:0;border-radius:14px;padding:0 20px;background:#1d433b;color:white;font:inherit;font-size:14px;cursor:pointer}.admin-add-button:hover{background:#286254}.admin-add-button span{font-size:22px;line-height:1}.admin-content-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}.admin-content-card{display:flex;min-height:260px;flex-direction:column;padding:20px;border:1px solid #dfe7e3;border-radius:20px;background:#fff;box-shadow:0 8px 22px #203f3908}.admin-content-card__top{display:flex;justify-content:space-between;align-items:center}.admin-content-card__symbol{display:grid;width:44px;height:44px;place-items:center;border-radius:14px;background:#eaf2ef;color:#1d6256;font-size:24px}.admin-content-card__id{color:#8a9b95;font-size:12px}.admin-content-card h2{margin:17px 0 0;font-size:19px;font-weight:600}.admin-content-card__subtitle{margin:5px 0 0;color:#71827d;font-size:13px}.admin-recipe-plants{display:flex;flex-wrap:wrap;gap:6px;margin-top:10px}.admin-recipe-plants span{border-radius:99px;background:#eaf2ef;padding:4px 9px;color:#1d6256;font-size:11px}.admin-content-card__copy{display:-webkit-box;overflow:hidden;margin:12px 0 20px;color:#64756f;font-size:14px;line-height:1.55;-webkit-box-orient:vertical;-webkit-line-clamp:3}.admin-content-card footer{display:flex;gap:10px;margin-top:auto}.admin-content-card footer button{min-height:38px;border:1px solid #cbd8d3;border-radius:12px;padding:0 13px;background:white;color:#203f39;font:inherit;font-size:13px;cursor:pointer}.admin-content-card footer .danger{border-color:#f0d7d7;color:#b52f35}.admin-content-card footer button:disabled{opacity:.55}.admin-empty-state{display:grid;min-height:300px;place-items:center;align-content:center;gap:12px;margin-top:32px;border:1px dashed #cbd8d3;border-radius:24px;padding:32px;text-align:center}.admin-empty-state__plus{color:#9aa9a4;font-size:42px}.admin-empty-state h2{margin:0;font-size:21px;font-weight:500}.admin-empty-state p{margin:0 0 8px;color:#788780;font-size:14px}
@media(max-width:1000px){.admin-content-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:620px){.admin-page-header{align-items:flex-start;flex-direction:column}.admin-content-grid{grid-template-columns:1fr}}
</style>
