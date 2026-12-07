<script setup lang="ts">
import { usePlantDetail, type PlantDetailProps } from '../model/usePlantDetail';
import { AppIcon, DetailNav } from '@/shared/ui';
import { CommentsSection } from '@/features/comment';
import { RecipeCard, openRecipe } from '@/entities/recipe';
import PlantTagGroups from './PlantTagGroups.vue';
import waterIcon from '@/assets/incons/water.svg';
import tempIcon from '@/assets/incons/temp.svg';
import weatherIcon from '@/assets/incons/pogoda.svg';
import typeIcon from '@/assets/incons/type.svg';

const props = defineProps<PlantDetailProps>();
const emit = defineEmits<{ close: [] }>();
const {
    activeSection, activePlant, name, latinName, selectedPlantName, description, temperature,
    relatedPlants, select, scrollTo, togglePlantFavorite, favoriteProcessing,
} = usePlantDetail(props);
</script>

<template>
    <main class="grid grid-cols-[minmax(0,1fr)] justify-items-center min-h-[calc(100dvh-4.5rem)] text-[#1d4039] bg-[#f7f8f6]">
        <div class="grid w-full max-w-[1500px] grid-cols-[minmax(300px,.85fr)_minmax(0,1.55fr)] gap-[clamp(24px,3vw,52px)] px-[clamp(16px,3vw,42px)] pt-8 pb-[72px] max-[980px]:grid-cols-[minmax(220px,.68fr)_minmax(0,1.4fr)] max-[980px]:gap-[22px] max-[980px]:px-[18px] max-[700px]:block max-[700px]:px-[14px] max-[700px]:pt-[18px] max-[700px]:pb-[46px]">
            <aside class="relative flex h-auto min-h-0 flex-col pb-[18px] min-[701px]:sticky min-[701px]:top-[90px] min-[701px]:h-[calc(100dvh-112px)] min-[701px]:min-h-[580px] min-[701px]:pb-0 max-[700px]:relative max-[700px]:top-auto max-[700px]:h-auto max-[700px]:min-h-0 max-[700px]:pb-[18px]" aria-label="Растения этого рода">
                <button class="flex items-center gap-2 self-start text-[#73827d] text-[13px]" type="button" @click="emit('close')">
                    <AppIcon name="chevron" class="size-4 rotate-180" /> Назад к каталогу
                </button>
                <div class="relative z-[1] px-0 pt-[15px] pb-[14px] pl-[5%] min-[701px]:pt-[22px] min-[701px]:pb-3 min-[701px]:pl-[8%]">
                    <span class="text-[#8a9892] text-[11px] font-bold tracking-[.14em] uppercase">Растения рода</span>
                    <h1 class="relative -top-1 text-[#1d4039] text-[clamp(42px,5vw,70px)] font-[850] tracking-[-.06em] leading-[.96] max-[700px]:text-5xl">{{ name }}</h1>
                    <p class="pt-[10px] text-[#788882] font-[Georgia,serif] text-[15px] italic">{{ latinName }}</p>
                </div>
                <div class="grid h-[clamp(210px,30vh,340px)] min-h-0 flex-none place-items-center overflow-hidden rounded-[26px] bg-[radial-gradient(ellipse_at_50%_62%,#e8f1e4_0%,#f7f9f6_69%)] max-[700px]:h-[min(52vw,260px)] max-[700px]:min-h-[170px] max-[700px]:max-h-[260px]">
                    <img v-if="activePlant?.image_url" class="size-full p-3 object-contain drop-shadow-[0_14px_14px_rgb(41_80_46_/_10%)]" :src="activePlant.image_url" :alt="activePlant.name" />
                    <AppIcon v-else name="leaf" class="h-20 w-20" />
                </div>
                <div v-if="plants.length" class="min-h-0 pt-5 min-[701px]:flex-1">
                    <div class="flex items-center justify-between gap-2 pb-2 px-1">
                        <h2 class="text-[#315d50] text-[12px] font-semibold">Растения рода</h2>
                        <span class="text-[#8a9892] text-[11px]">{{ plants.length }}</span>
                    </div>
                    <div class="flex w-[calc(100vw-28px)] gap-2 overflow-x-auto overflow-y-hidden px-0.5 pb-2 [scrollbar-color:#bed0c5_transparent] [scrollbar-width:thin] min-[701px]:grid min-[701px]:w-auto min-[701px]:max-h-full min-[701px]:content-start min-[701px]:gap-2 min-[701px]:overflow-x-hidden min-[701px]:overflow-y-auto min-[701px]:pr-1.5">
                    <button
                        v-for="plant in plants"
                        :key="plant.id"
                        type="button"
                        class="grid min-w-[190px] min-h-[70px] grid-cols-[46px_minmax(0,1fr)_14px] items-center gap-2 px-2.5 py-2 rounded-2xl border border-[#e4ebe6] text-left text-[#1d4039] bg-white transition-[border-color,background,box-shadow] duration-200 hover:border-[#a7c3b4] min-[701px]:min-w-0 min-[701px]:min-h-[70px] min-[701px]:grid-cols-[46px_minmax(0,1fr)_14px] min-[701px]:gap-2.5 min-[701px]:px-2 min-[701px]:py-1.5"
                        :class="activePlant?.id === plant.id ? 'border-[#236357] bg-[#eff5f0] shadow-[0_4px_12px_rgb(29_64_57_/_8%)]' : 'shadow-[0_2px_8px_rgb(29_64_57_/_3%)]'"
                        :aria-pressed="activePlant?.id === plant.id"
                        @click="select(plant)"
                    >
                        <span class="grid size-[46px] place-items-center overflow-hidden rounded-xl bg-[#f5f8f4]">
                            <img v-if="plant.image_url" class="size-full p-0.5 object-contain" :src="plant.image_url" alt="" />
                            <AppIcon v-else name="leaf" />
                        </span>
                        <span class="grid min-w-0 gap-0.5">
                            <strong class="overflow-hidden text-ellipsis whitespace-nowrap text-[12px] font-semibold">{{ plant.name }}</strong>
                            <small class="overflow-hidden text-ellipsis whitespace-nowrap text-[#8b9992] font-[Georgia,serif] text-[10px] italic">{{ latinName }}</small>
                        </span>
                        <AppIcon name="chevron" :tone="activePlant?.id === plant.id ? 'green' : 'muted'" class="size-3.5" />
                    </button>
                    </div>
                </div>
                <div v-else class="grid min-h-[110px] flex-1 content-center justify-items-center gap-[9px] p-[clamp(20px,2.4vw,34px)] rounded-[25px] border border-[#edf0ed] pl-[8%] text-center text-[#779181] bg-white shadow-[0_8px_26px_rgb(29_64_57_/_3%)] max-[700px]:rounded-[19px] max-[700px]:pl-0">
                    <AppIcon name="leaf" class="h-8 w-8" />
                    <p class="text-[#7d8c85] text-[13px]">Пока нет растений этого рода.</p>
                </div>
            </aside>

            <div class="grid min-w-0 gap-3 pr-0 min-[981px]:pr-[68px] max-[980px]:pr-12 max-[700px]:pr-0">
                <DetailNav :active-section="activeSection" :favorite-count="activePlant?.favorites_count" :is-favorite="activePlant?.is_favorite" :favorite-pending="favoriteProcessing" @navigate="scrollTo" @favorite="togglePlantFavorite" />

                <div class="flex flex-col gap-[14px] max-[700px]:gap-[10px]">
                    <section id="plant-overview" class="scroll-mt-6">
                        <div class="rounded-[25px] border border-[#edf0ed] p-[clamp(20px,2.4vw,34px)] bg-white shadow-[0_8px_26px_rgb(29_64_57_/_3%)] max-[700px]:rounded-[19px]">
                            <div class="flex items-center justify-between gap-[18px]">
                                <div>
                                    <p class="text-[#8a9892] text-[11px] font-bold tracking-[.14em] uppercase">Знакомство с растением</p>
                                    <h2 class="pt-1 text-[clamp(23px,2.3vw,32px)] font-[650] tracking-[-.035em]">{{ selectedPlantName }}</h2>
                                </div>
                            </div>
                            <p class="max-w-[850px] py-5 text-[#4f625b] text-[15px] leading-[1.8] max-[700px]:text-[13px] max-[700px]:leading-[1.7]">{{ description }}</p>
                        </div>

                        <div class="grid grid-cols-4 gap-[10px] max-[980px]:grid-cols-2 max-[700px]:gap-[7px]">
                            <article class="flex min-h-[124px] flex-col items-center justify-center gap-[6px] rounded-[21px] border border-[#edf0ed] px-2 py-[14px] text-center bg-white max-[700px]:min-h-28 max-[700px]:rounded-2xl">
                                <img :src="waterIcon" alt="" class="size-9 object-contain" /><strong class="max-w-full text-[#5894c3] text-xs font-[650]">{{ activePlant?.watering_frequency || '1–2 раза в неделю' }}</strong><span class="text-[#8b9691] text-[10px]">Полив</span>
                            </article>
                            <article class="flex min-h-[124px] flex-col items-center justify-center gap-[6px] rounded-[21px] border border-[#edf0ed] px-2 py-[14px] text-center bg-white max-[700px]:min-h-28 max-[700px]:rounded-2xl">
                                <img :src="tempIcon" alt="" class="size-9 object-contain" /><strong class="max-w-full text-[#c96a6a] text-xs font-[650]">{{ temperature }}</strong><span class="text-[#8b9691] text-[10px]">Температура</span>
                            </article>
                            <article class="flex min-h-[124px] flex-col items-center justify-center gap-[6px] rounded-[21px] border border-[#edf0ed] px-2 py-[14px] text-center bg-white max-[700px]:min-h-28 max-[700px]:rounded-2xl">
                                <img :src="typeIcon" alt="" class="size-9 object-contain" /><strong class="max-w-full text-[#1d4039] text-xs font-[650]">{{ activePlant?.sunlight || 'Астровые' }}</strong><span class="text-[#8b9691] text-[10px]">Семейство</span>
                            </article>
                            <article class="flex min-h-[124px] flex-col items-center justify-center gap-[6px] rounded-[21px] border border-[#edf0ed] px-2 py-[14px] text-center bg-white max-[700px]:min-h-28 max-[700px]:rounded-2xl">
                                <img :src="weatherIcon" alt="" class="size-9 object-contain" /><strong class="max-w-full text-[#87958f] text-xs font-[650]">{{ activePlant?.height ? `${activePlant.height} см` : 'Солнце / полутень' }}</strong><span class="text-[#8b9691] text-[10px]">Условия роста</span>
                            </article>
                        </div>

                        <PlantTagGroups :tags="activePlant?.tags ?? []" />

                        <div class="rounded-[25px] border border-[#edf0ed] p-[clamp(20px,2.4vw,34px)] bg-white shadow-[0_8px_26px_rgb(29_64_57_/_3%)] max-[700px]:rounded-[19px]">
                            <p class="text-[#8a9892] text-[11px] font-bold tracking-[.14em] uppercase">Как использовать</p>
                            <h3 class="pt-0.5 pb-5 text-[19px] font-semibold">Сбор и уход</h3>
                            <div class="grid grid-cols-2 gap-3 pb-3 max-[700px]:grid-cols-1">
                                <div class="p-[18px] rounded-2xl bg-[#f7f9f7]"><h4 class="pb-2 text-[#315d50] text-sm">Сбор</h4><p class="text-[#687871] text-[13px] leading-[1.7]">{{ activePlant?.collection || 'Собирайте верхушки и листья в период цветения. Выбирайте чистые места вдали от дорог.' }}</p></div>
                                <div class="p-[18px] rounded-2xl bg-[#f7f9f7]"><h4 class="pb-2 text-[#315d50] text-sm">Подготовка</h4><p class="text-[#687871] text-[13px] leading-[1.7]">{{ activePlant?.preparation || 'Бережно переберите сырьё и разложите тонким слоем в сухом, хорошо проветриваемом месте.' }}</p></div>
                                <div class="p-[18px] rounded-2xl bg-[#f7f9f7]"><h4 class="pb-2 text-[#315d50] text-sm">Сушка</h4><p class="text-[#687871] text-[13px] leading-[1.7]">{{ activePlant?.drying || 'Сушите небольшими пучками в тени, избегая прямых солнечных лучей.' }}</p></div>
                                <div class="p-[18px] rounded-2xl bg-[#f7f9f7]"><h4 class="pb-2 text-[#315d50] text-sm">Хранение</h4><p class="text-[#687871] text-[13px] leading-[1.7]">{{ activePlant?.storage || 'Храните сухое сырьё в бумажном пакете или стеклянной банке в тёмном месте.' }}</p></div>
                            </div>
                            <div class="flex items-center gap-[9px] px-[15px] py-[13px] rounded-[13px] text-[#507265] text-xs bg-[#eaf3ed]"><span>{{ activePlant?.readiness_check || 'Готовое сырьё легко ломается и сохраняет естественный аромат.' }}</span></div>
                        </div>
                    </section>

                    <section id="plant-recipes" class="scroll-mt-6">
                        <div class="rounded-[25px] border border-[#edf0ed] p-[clamp(21px,3vw,38px)] bg-white shadow-[0_8px_26px_rgb(29_64_57_/_3%)] max-[700px]:rounded-[19px]">
                            <div class="flex items-center justify-between gap-[18px]"><div><p class="text-[#8a9892] text-[11px] font-bold tracking-[.14em] uppercase">Идеи и инструкции</p><h2 class="pt-1 text-[clamp(23px,2.3vw,32px)] font-[650] tracking-[-.035em]">Рецепты</h2></div><span v-if="activePlant?.recipes?.length" class="grid size-[38px] place-items-center rounded-full text-[#456a60] text-[13px] bg-[#eef4f0]">{{ String(activePlant.recipes.length).padStart(2, '0') }}</span></div>
                            <div v-if="activePlant?.recipes?.length" class="grid grid-cols-3 gap-3 pt-6 max-[700px]:grid-cols-2">
                                <RecipeCard v-for="recipe in activePlant.recipes" :key="recipe.id" :recipe="recipe" @open="openRecipe($event.id)" />
                            </div>
                            <p v-else class="pt-5 text-[#7d8c85] text-[13px]">Для этого растения рецептов пока нет.</p>
                        </div>
                    </section>

                    <section id="plant-similar" class="scroll-mt-6">
                        <div class="rounded-[25px] border border-[#edf0ed] p-[clamp(21px,3vw,38px)] bg-white shadow-[0_8px_26px_rgb(29_64_57_/_3%)] max-[700px]:rounded-[19px]">
                            <div class="flex items-center justify-between gap-[18px]"><div><p class="text-[#8a9892] text-[11px] font-bold tracking-[.14em] uppercase">В той же коллекции</p><h2 class="pt-1 text-[clamp(23px,2.3vw,32px)] font-[650] tracking-[-.035em]">Похожие растения</h2></div><button type="button" class="flex items-center gap-[6px] text-[#397164] text-xs">Смотреть все <AppIcon name="chevron" tone="teal" class="size-[14px]" /></button></div>
                            <div class="grid grid-cols-3 gap-3 pt-6 max-[700px]:grid-cols-2">
                                <article v-for="(related, index) in relatedPlants" :key="related.id" class="relative min-w-0 overflow-hidden p-3 rounded-[18px] border border-[#2f685c] bg-[#fcfdfb] max-[700px]:last:hidden">
                                    <span class="absolute top-[9px] left-[10px] text-[#749086] text-[10px]">0{{ index + 1 }}</span>
                                    <img v-if="related.image_url" class="block w-full h-[154px] object-contain" :src="related.image_url" :alt="related.name" />
                                    <AppIcon v-else name="leaf" class="block w-full h-[154px] p-12 text-[#739c6c]" />
                                    <h3 class="pt-0.5 pb-[3px] text-sm font-[750]">{{ related.name }}</h3><p class="text-[#75867e] font-[Georgia,serif] text-[11px] italic">{{ latinName }}</p>
                                </article>
                                <p v-if="relatedPlants.length === 0" class="col-span-full text-[#7d8c85] text-[13px]">Других растений в этом роде пока нет.</p>
                            </div>
                        </div>
                    </section>

                    <section id="plant-comments" class="scroll-mt-6">
                        <CommentsSection :key="activePlant?.id" :comments="activePlant?.comments" entity-type="plant" :entity-id="activePlant?.id ?? 0" :sort="props.commentSort" />
                    </section>
                </div>
            </div>
        </div>
    </main>
</template>
