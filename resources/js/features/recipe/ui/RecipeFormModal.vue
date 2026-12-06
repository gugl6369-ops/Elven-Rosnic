<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import type { AdminRecipe } from '@/entities/recipe/model/types';

const props = defineProps<{ recipe?: AdminRecipe | null; plants: { id: number; name: string }[] }>();
const emit = defineEmits<{ close: [] }>();
const form = useForm({
    name: props.recipe?.name ?? '',
    additional: props.recipe?.additional ?? '',
    description: props.recipe?.description ?? '',
    advice: props.recipe?.advice ?? '',
    recipe: props.recipe?.recipe ?? '',
    healthy: props.recipe?.healthy ?? '',
    plant_ids: props.recipe?.plants?.map(({ id }) => id) ?? [] as number[],
});

const submit = (): void => {
    const options = { preserveScroll: true, onSuccess: () => emit('close') };
    if (props.recipe) form.put(`/admin/recipes/${props.recipe.id}`, options);
    else form.post('/admin/recipes', options);
};
</script>

<template>
    <div class="admin-modal-backdrop" @click.self="emit('close')">
        <section class="admin-modal" role="dialog" aria-modal="true" aria-labelledby="recipe-form-title">
            <header class="admin-modal__header">
                <div><p class="admin-eyebrow">Рецепты</p><h2 id="recipe-form-title">{{ recipe ? 'Редактировать рецепт' : 'Новый рецепт' }}</h2></div>
                <button type="button" class="admin-icon-button" aria-label="Закрыть" @click="emit('close')">×</button>
            </header>
            <form class="admin-form" @submit.prevent="submit">
                <label>Название *<input v-model="form.name" required maxlength="255"><small v-if="form.errors.name">{{ form.errors.name }}</small></label>
                <label>Краткая подпись<input v-model="form.additional" maxlength="255"><small v-if="form.errors.additional">{{ form.errors.additional }}</small></label>
                <label>Описание<textarea v-model="form.description" maxlength="255" rows="2"/><small v-if="form.errors.description">{{ form.errors.description }}</small></label>
                <label>Совет<textarea v-model="form.advice" maxlength="255" rows="2"/><small v-if="form.errors.advice">{{ form.errors.advice }}</small></label>
                <label>Приготовление *<textarea v-model="form.recipe" required maxlength="1500" rows="4"/><small v-if="form.errors.recipe">{{ form.errors.recipe }}</small></label>
                <label>Польза *<textarea v-model="form.healthy" required maxlength="500" rows="3"/><small v-if="form.errors.healthy">{{ form.errors.healthy }}</small></label>
                <fieldset class="admin-plant-options"><legend>Растения для рецепта</legend><label v-for="plant in props.plants" :key="plant.id"><input v-model="form.plant_ids" type="checkbox" :value="plant.id">{{ plant.name }}</label><small v-if="form.errors.plant_ids">{{ form.errors.plant_ids }}</small><span v-if="!props.plants.length">Растения пока не добавлены.</span></fieldset>
                <footer><button type="button" class="admin-secondary-button" :disabled="form.processing" @click="emit('close')">Отмена</button><button class="admin-add-button" type="submit" :disabled="form.processing">{{ form.processing ? 'Сохранение…' : 'Сохранить' }}</button></footer>
            </form>
        </section>
    </div>
</template>

<style scoped>
.admin-plant-options{display:flex;flex-wrap:wrap;gap:8px;border:0;padding:0}.admin-plant-options legend{width:100%;margin-bottom:4px;font-size:14px;font-weight:600}.admin-plant-options label{display:flex;align-items:center;gap:7px;border:1px solid #d6e1dd;border-radius:99px;padding:8px 11px;font-size:13px;font-weight:400}.admin-plant-options input{width:16px;height:16px;padding:0;accent-color:#1d6256}.admin-plant-options>span{font-size:13px;color:#71827d}
</style>

