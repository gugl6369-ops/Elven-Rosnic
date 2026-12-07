<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import type { Recipe } from '@/entities/recipe';
import { openPlant } from '@/entities/plant';
import { useFavoriteToggle } from '@/features/favorite';
import { CommentsSection } from '@/features/comment';
import { AppIcon, DetailNav } from '@/shared/ui';
import ingredientsIcon from '@/assets/incons/book.svg';
import preparationIcon from '@/assets/incons/reciep.svg';
import commentsIcon from '@/assets/incons/comments.svg';
import decorLine from '@/assets/incons/decore-line.svg';
import arrayArrow from '@/assets/incons/array.svg';

const props = defineProps<{ recipe: Recipe; commentSort: 'newest' | 'oldest' }>();
const sections = [
    { id: 'ingredients', label: 'Ингредиенты', icon: 'book', iconSrc: ingredientsIcon },
    { id: 'steps', label: 'Приготовление', icon: 'mortar', iconSrc: preparationIcon },
    { id: 'comments', label: 'Комментарии', icon: 'comment', iconSrc: commentsIcon },
] as const;
const activeSection = ref('ingredients');
const ingredientRow = ref<HTMLElement | null>(null);
const { processing: favoriteProcessing, toggle: toggleFavorite } = useFavoriteToggle();
const steps = computed(() => (props.recipe.recipe ?? '').split(/\r?\n/).map((step) => step.trim()).filter(Boolean));
const ingredients = computed(() => {
    const plants = props.recipe.plants ?? [];
    const added = new Set<number>();
    const items = (props.recipe.ingredients ?? []).map((ingredient) => {
        const plant = plants.find(({ id, name, genus }) => id === ingredient.plant_id || [name, genus?.name].some((value) => value?.toLocaleLowerCase() === ingredient.name.toLocaleLowerCase()));
        if (plant) added.add(plant.id);
        return { ...ingredient, plant };
    });

    return [...items, ...plants.filter(({ id }) => !added.has(id)).map((plant) => ({
        name: plant.name, amount: '', plant,
    }))];
});
const scrollIngredients = (direction: number) => ingredientRow.value?.scrollBy({ left: direction * 240, behavior: 'smooth' });
const navigate = (id: string) => {
    activeSection.value = id;
    document.getElementById(`recipe-${id}`)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
};
const updateSection = () => {
    const visible = [...sections].filter(({ id }) =>
        (document.getElementById(`recipe-${id}`)?.getBoundingClientRect().top ?? Infinity) < window.innerHeight * .55,
    ).at(-1);
    if (visible) activeSection.value = visible.id;
};
onMounted(() => window.addEventListener('scroll', updateSection, { passive: true }));
onUnmounted(() => window.removeEventListener('scroll', updateSection));
</script>

<template>
    <main class="min-h-[calc(100dvh-4.5rem)] bg-[#f7f8f6] text-[#1d4039]">
        <div class="mx-auto grid w-full max-w-[1500px] grid-cols-[minmax(300px,.85fr)_minmax(0,1.55fr)] gap-[clamp(24px,3vw,52px)] px-[clamp(16px,3vw,42px)] py-6 pb-16 max-[900px]:grid-cols-[minmax(240px,.75fr)_minmax(0,1.25fr)] max-[700px]:grid-cols-1 max-[700px]:gap-4">
            <aside class="sticky top-6 h-[calc(100dvh-7.5rem)] min-h-0 self-start max-[700px]:static max-[700px]:h-[min(120vw,680px)] max-[700px]:min-h-[420px]">
                <button class="pb-3 text-[13px] text-[#73827d]" type="button" @click="router.visit('/catalog')">← Назад в каталог</button>
                <div class="relative h-[calc(100%-42px)] overflow-hidden rounded-[26px] bg-[#e9eee9] shadow-[0_14px_38px_rgb(29_64_57_/_10%)]">
                    <img v-if="recipe.image_url" :src="recipe.image_url" :alt="recipe.name" class="absolute inset-0 size-full object-cover" />
                    <div v-else class="absolute inset-0 grid place-items-center text-[#81968d]"><AppIcon name="leaf" tone="muted" class="size-20" /></div>
                    <div class="absolute inset-x-[7%] top-[3%] rounded-[20px] border border-[#c7af94] p-1.5 bg-white/95 text-center text-[#a96819] shadow-sm">
                        <div class="rounded-[15px] border border-dashed border-[#c7af94] px-3 py-3">
                            <p class="font-serif text-[clamp(28px,3vw,44px)] leading-tight">{{ recipe.name }}</p>
                            <p class="pt-1 font-serif text-[13px] text-[#a9947d]">{{ recipe.additional }}</p>
                        </div>
                    </div>
                    <div v-if="recipe.advice" class="absolute inset-x-[7%] bottom-[3%] rounded-[18px] border border-[#c7af94] p-1.5 bg-white/95 text-[#a96819] shadow-sm">
                        <div class="rounded-[13px] border border-dashed border-[#c7af94] px-3 py-2.5">
                            <p class="font-serif text-[18px]">✿ Совет</p>
                            <p class="pt-1 font-serif text-[12px] leading-relaxed text-[#a9947d]">{{ recipe.advice }}</p>
                        </div>
                    </div>
                </div>
            </aside>

            <div class="grid min-w-0 content-start gap-4 pr-[64px] max-[900px]:pr-12 max-[700px]:pr-0">
                <DetailNav :active-section="activeSection" :sections="sections" :favorite-count="recipe.favorites_count" :is-favorite="recipe.is_favorite" :favorite-pending="favoriteProcessing" @navigate="navigate" @favorite="toggleFavorite(recipe, 'recipe')" />

                <section id="recipe-ingredients" class="scroll-mt-5 rounded-[25px] bg-white p-[clamp(20px,3vw,36px)] shadow-[0_8px_26px_rgb(29_64_57_/_4%)]">
                    <header class="pb-5 text-center"><p class="font-serif text-[26px] tracking-[.12em] text-[#a96819]">Ингредиенты</p><img :src="decorLine" alt="" class="mx-auto mt-1 h-[26px] w-[186px] object-contain" /></header>
                    <div v-if="ingredients.length" class="flex min-w-0 items-center gap-2">
                        <button type="button" class="grid size-9 shrink-0 place-items-center" aria-label="Прокрутить ингредиенты назад" @click="scrollIngredients(-1)"><img :src="arrayArrow" alt="" class="h-7 w-9 object-contain" /></button>
                        <div ref="ingredientRow" class="flex min-w-0 flex-1 gap-3 overflow-x-auto scroll-smooth px-1 pb-2 [scrollbar-width:thin]">
                            <button v-for="(ingredient, index) in ingredients" :key="`${ingredient.name}-${index}`" type="button" class="grid w-[116px] shrink-0 cursor-pointer justify-items-center rounded-2xl bg-[#fbf8f2] p-3 text-center text-[#9a681e] transition-shadow hover:shadow-md" :class="ingredient.plant && 'focus-visible:outline-2 focus-visible:outline-[#a96819]'" :aria-label="ingredient.plant ? `Открыть растение ${ingredient.plant.name}` : ingredient.name" @click="ingredient.plant && openPlant(ingredient.plant.id)">
                                <img v-if="ingredient.plant?.image_url" :src="ingredient.plant.image_url" :alt="ingredient.plant.name" class="h-[78px] w-full object-contain" />
                                <AppIcon v-else name="leaf" tone="green" class="h-[78px] w-full p-5 text-[#70956a]" />
                                <strong class="pt-1 text-[13px]">{{ ingredient.plant?.name ?? ingredient.name }}</strong><span class="pt-0.5 text-[12px]">{{ ingredient.amount }}</span>
                            </button>
                        </div>
                        <button type="button" class="grid size-9 shrink-0 place-items-center" aria-label="Прокрутить ингредиенты вперёд" @click="scrollIngredients(1)"><img :src="arrayArrow" alt="" class="h-7 w-9 rotate-180 object-contain" /></button>
                    </div>
                    <p v-else class="text-center text-[13px] text-[#829089]">Состав пока не указан.</p>
                    <p v-if="recipe.description" class="pt-5 text-center text-[14px] leading-relaxed text-[#687871]">{{ recipe.description }}</p>
                    <div v-if="recipe.tags?.length" class="flex flex-wrap justify-center gap-2 pt-5" aria-label="Теги рецепта"><span v-for="tag in recipe.tags" :key="tag.id" class="rounded-full border border-[#d6e1dd] px-3 py-1.5 text-[12px] text-[#1d6256]" :title="tag.category">{{ tag.name }}</span></div>
                </section>

                <section id="recipe-steps" class="scroll-mt-5 rounded-[25px] bg-white p-[clamp(20px,3vw,36px)] shadow-[0_8px_26px_rgb(29_64_57_/_4%)]">
                    <header class="pb-5 text-center"><p class="font-serif text-[26px] text-[#a96819]">Как приготовить?</p><img :src="decorLine" alt="" class="mx-auto mt-1 h-[26px] w-[186px] object-contain" /></header>
                    <ol class="grid gap-4">
                        <li v-for="(step, index) in steps" :key="index" class="grid grid-cols-[36px_minmax(0,1fr)] items-start gap-3 rounded-2xl bg-[#fcfaf6] p-4">
                            <span class="font-serif text-[24px] text-[#bd791d]">{{ index + 1 }}.</span><p class="pt-1 text-[14px] leading-[1.7] text-[#4f625b]">{{ step }}</p>
                        </li>
                    </ol>
                    <div v-if="recipe.healthy" class="pt-7 text-center"><h3 class="font-serif text-[21px] text-[#a96819]">Полезно знать</h3><img :src="decorLine" alt="" class="mx-auto mt-1 h-[26px] w-[186px] object-contain" /><p class="mx-auto max-w-2xl pt-4 text-[13px] leading-relaxed text-[#687871]">{{ recipe.healthy }}</p></div>
                </section>

                <CommentsSection id="recipe-comments" class="scroll-mt-5" :comments="recipe.comments" entity-type="recipe" :entity-id="recipe.id" :sort="commentSort" />
            </div>
        </div>
    </main>
</template>
