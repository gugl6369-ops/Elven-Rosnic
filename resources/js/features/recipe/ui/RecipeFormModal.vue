<script setup lang="ts">
import { onBeforeUnmount, ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import type { AdminRecipe } from '@/entities/recipe/model/types';
import { saveRecipe } from '../api/adminRecipeApi';

const props = defineProps<{ recipe?: AdminRecipe | null; plants: { id: number; name: string }[]; tags: Record<string, { id: number; name: string }[]> }>();
const emit = defineEmits<{ close: [] }>();
const preview = ref(props.recipe?.image_url ?? '');
const ingredientsText = ref((props.recipe?.ingredients ?? []).map(({ name, amount }) => `${name} | ${amount}`).join('\n'));
const form = useForm({
    name: props.recipe?.name ?? '',
    additional: props.recipe?.additional ?? '',
    description: props.recipe?.description ?? '',
    advice: props.recipe?.advice ?? '',
    recipe: props.recipe?.recipe ?? '',
    healthy: props.recipe?.healthy ?? '',
    image: null as File | null,
    ingredients: props.recipe?.ingredients ?? [] as { name: string; amount: string; plant_id?: number }[],
    plant_ids: props.recipe?.plants?.map(({ id }) => id) ?? [] as number[],
    tag_ids: props.recipe?.tags?.map(({ id }) => id) ?? [] as number[],
});

const chooseImage = (event: Event): void => {
    const file = (event.target as HTMLInputElement).files?.[0] ?? null;
    if (preview.value.startsWith('blob:')) URL.revokeObjectURL(preview.value);
    form.image = file;
    preview.value = file ? URL.createObjectURL(file) : props.recipe?.image_url ?? '';
};
const parseIngredients = (): NonNullable<AdminRecipe['ingredients']> => ingredientsText.value.split(/\r?\n/).flatMap((line) => {
    const [name, amount] = line.split('|').map((value) => value.trim());
    if (!name || !amount) return [];
    const plant = props.plants.find(({ id, name: plantName }) => form.plant_ids.includes(id) && plantName.toLowerCase() === name.toLowerCase());
    return [{ name, amount, ...(plant ? { plant_id: plant.id } : {}) }];
});
const submit = (): void => {
    form.ingredients = parseIngredients();
    saveRecipe(form, props.recipe?.id ?? null, { preserveScroll: true, onSuccess: () => emit('close') });
};
onBeforeUnmount(() => { if (preview.value.startsWith('blob:')) URL.revokeObjectURL(preview.value); });
</script>

<template>
    <div class="fixed inset-0 z-[60] grid place-items-center p-[18px] bg-[#10251f]/[.53] backdrop-blur-sm" @click.self="emit('close')">
        <section class="w-[min(100%,700px)] max-h-[90dvh] overflow-auto p-[26px] rounded-3xl text-[#203f39] bg-white shadow-[0_24px_70px_#10251f30] max-[600px]:p-5 max-[600px]:rounded-[20px]" role="dialog" aria-modal="true" aria-labelledby="recipe-form-title">
            <header class="flex items-start justify-between gap-[18px] pb-[22px]">
                <div><p class="text-[#8a9892] text-[11px] font-bold tracking-[.14em] uppercase">Рецепты</p><h2 id="recipe-form-title" class="text-[25px] font-semibold">{{ recipe ? 'Редактировать рецепт' : 'Новый рецепт' }}</h2></div>
                <button type="button" class="size-[38px] rounded-full border-0 text-[#203f39] text-[25px] bg-[#eef3f1] cursor-pointer" aria-label="Закрыть" @click="emit('close')">×</button>
            </header>
            <form class="grid gap-[15px] [&_label]:grid [&_label]:gap-[7px] [&_label]:text-sm [&_label]:font-semibold [&_input]:w-full [&_input]:rounded-[13px] [&_input]:border [&_input]:border-[#cbd8d3] [&_input]:px-[14px] [&_input]:py-3 [&_input]:text-[#203f39] [&_input]:font-normal [&_input]:outline-none [&_input:focus]:border-[#1d6256] [&_input:focus]:shadow-[0_0_0_3px_#1d62561a] [&_textarea]:w-full [&_textarea]:resize-y [&_textarea]:rounded-[13px] [&_textarea]:border [&_textarea]:border-[#cbd8d3] [&_textarea]:px-[14px] [&_textarea]:py-3 [&_textarea]:text-[#203f39] [&_textarea]:font-normal [&_textarea]:outline-none [&_textarea:focus]:border-[#1d6256] [&_textarea:focus]:shadow-[0_0_0_3px_#1d62561a] [&_small]:text-[#b52f35] [&_small]:font-normal" @submit.prevent="submit">
                <label>Название *<input v-model="form.name" required maxlength="255"><small v-if="form.errors.name">{{ form.errors.name }}</small></label>
                <label>Краткая подпись<input v-model="form.additional" maxlength="255"><small v-if="form.errors.additional">{{ form.errors.additional }}</small></label>
                <label>Изображение<input type="file" accept="image/*" @change="chooseImage"><img v-if="preview" :src="preview" alt="Предпросмотр рецепта" class="max-h-40 max-w-full rounded-xl object-contain"></label>
                <label>Ингредиенты<textarea v-model="ingredientsText" rows="4" placeholder="Груша | 1 шт."></textarea><small>Каждый ингредиент с новой строки: название | количество</small></label>
                <label>Описание<textarea v-model="form.description" maxlength="255" rows="2"/><small v-if="form.errors.description">{{ form.errors.description }}</small></label>
                <label>Совет<textarea v-model="form.advice" maxlength="255" rows="2"/><small v-if="form.errors.advice">{{ form.errors.advice }}</small></label>
                <label>Приготовление *<textarea v-model="form.recipe" required maxlength="1500" rows="4"/><small v-if="form.errors.recipe">{{ form.errors.recipe }}</small></label>
                <label>Польза *<textarea v-model="form.healthy" required maxlength="500" rows="3"/><small v-if="form.errors.healthy">{{ form.errors.healthy }}</small></label>
                <fieldset class="flex flex-wrap gap-2 border-0 p-0"><legend class="w-full pb-1 text-sm font-semibold">Растения для рецепта</legend><label v-for="plant in props.plants" :key="plant.id" class="!flex !flex-row items-center gap-[7px] rounded-full border border-[#d6e1dd] px-[11px] py-2 text-[13px] font-normal text-nowrap"><input v-model="form.plant_ids" class="!h-4 !w-4 !p-0 accent-[#1d6256]" type="checkbox" :value="plant.id">{{ plant.name }}</label><small v-if="form.errors.plant_ids" class="text-[#b52f35] font-normal">{{ form.errors.plant_ids }}</small><span v-if="!props.plants.length" class="text-[13px] text-[#71827d]">Растения пока не добавлены.</span></fieldset>
                <fieldset class="grid gap-3 border-0 p-0"><legend class="w-full pb-1 text-sm font-semibold">Теги рецепта</legend><div v-for="[category, categoryTags] in Object.entries(props.tags)" :key="category" class="grid gap-2"><p class="text-[13px] font-medium capitalize text-[#71827d]">{{ category }}</p><div class="flex flex-wrap gap-2"><label v-for="tag in categoryTags" :key="tag.id" class="flex items-center gap-[7px] rounded-full border border-[#d6e1dd] px-[11px] py-2 text-[13px] font-normal"><input v-model="form.tag_ids" class="size-4 accent-[#1d6256]" type="checkbox" :value="tag.id">{{ tag.name }}</label></div></div><small v-if="form.errors.tag_ids" class="text-[#b52f35] font-normal">{{ form.errors.tag_ids }}</small><span v-if="!Object.keys(props.tags).length" class="text-[13px] text-[#71827d]">Теги пока не добавлены.</span></fieldset>
                <footer class="flex justify-end gap-[10px] pt-[10px] max-[600px]:flex-col-reverse [&>button]:min-h-11 [&>button]:px-[18px] [&>button]:rounded-[14px] [&>button]:cursor-pointer [&>button]:disabled:opacity-60 max-[600px]:[&>button]:w-full"><button type="button" class="border border-[#cbd8d3] text-[#203f39] bg-white" :disabled="form.processing" @click="emit('close')">Отмена</button><button class="border border-[#1d6256] text-white bg-[#1d6256] disabled:opacity-60" type="submit" :disabled="form.processing">{{ form.processing ? 'Сохранение…' : 'Сохранить' }}</button></footer>
            </form>
        </section>
    </div>
</template>
