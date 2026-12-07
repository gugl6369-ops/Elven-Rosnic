<script setup lang="ts">
import { ref } from 'vue';
import { AppIcon } from '@/shared/ui';
import bookIcon from '@/assets/incons/book.svg';
import recipeIcon from '@/assets/incons/reciep.svg';
import cardIcon from '@/assets/incons/card.svg';
import commentsIcon from '@/assets/incons/comments.svg';

type Section = { id: string; label: string; icon: 'leaf' | 'water' | 'grip' | 'comment' | 'book' | 'mortar'; iconSrc?: string };
const props = withDefaults(defineProps<{
    activeSection: string;
    sections?: readonly Section[];
    favoriteCount?: number;
    isFavorite?: boolean;
    favoritePending?: boolean;
}>(), { favoriteCount: 0, isFavorite: false, favoritePending: false });
const emit = defineEmits<{ navigate: [id: string]; favorite: [] }>();
const shareFocused = ref(false);

const plantSections: Section[] = [
    { id: 'overview', label: 'Описание', icon: 'book', iconSrc: bookIcon },
    { id: 'recipes', label: 'Рецепты', icon: 'mortar', iconSrc: recipeIcon },
    { id: 'similar', label: 'Похожие растения', icon: 'grip', iconSrc: cardIcon },
    { id: 'comments', label: 'Комментарии', icon: 'comment', iconSrc: commentsIcon },
];
const sections = props.sections ?? plantSections;
</script>

<template>
    <nav class="fixed z-20 top-1/2 right-[max(20px,calc((100vw-1500px)/2))] flex w-[62px] -translate-y-1/2 flex-col items-center gap-[5px] px-[7px] py-3 rounded-[20px] border border-[#edf0ed] bg-white/[.92] shadow-[0_12px_35px_rgb(29_64_57_/_9%)] backdrop-blur-xl max-[980px]:right-[10px] max-[980px]:w-[52px] max-[700px]:sticky max-[700px]:top-2 max-[700px]:right-auto max-[700px]:z-30 max-[700px]:w-full max-[700px]:translate-y-0 max-[700px]:flex-row max-[700px]:justify-around max-[700px]:gap-0.5 max-[700px]:p-[5px] max-[700px]:rounded-2xl" aria-label="Навигация по подробной карточке">
        <button type="button" class="grid size-[46px] place-items-center rounded-[14px] text-[#1d4039] hover:bg-[#f9eeee] hover:text-[#cf3d43] disabled:opacity-60 max-[700px]:size-10" :aria-label="props.isFavorite ? 'Убрать из избранного' : 'Добавить в избранное'" :aria-pressed="props.isFavorite" :disabled="props.favoritePending" @click="emit('favorite')">
            <span class="grid justify-items-center gap-0.5">
                <img :src="props.isFavorite ? '/image/card-like-filled.svg' : '/image/card-like.svg'" alt="" class="h-7 w-[31px] object-contain" />
                <small class="text-[9px] leading-none">{{ props.favoriteCount }}</small>
            </span>
        </button>
        <button
            v-for="section in sections"
            :key="section.id"
            type="button"
            class="group relative grid size-[46px] h-12 place-items-center rounded-[14px] transition-[color,background] duration-200 motion-reduce:transition-none max-[980px]:w-10 max-[700px]:w-[42px] max-[700px]:h-10"
            :class="props.activeSection === section.id ? 'bg-[#1d4039] text-white' : 'text-[#1d4039] hover:bg-[#1d4039] hover:text-white'"
            :aria-label="section.label"
            :aria-current="props.activeSection === section.id ? 'location' : undefined"
            @click="emit('navigate', section.id)"
        >
            <span v-if="section.iconSrc" class="h-6 w-6 bg-current transition-colors duration-200 [mask-repeat:no-repeat] [mask-position:center] [mask-size:contain] [-webkit-mask-repeat:no-repeat] [-webkit-mask-position:center] [-webkit-mask-size:contain]" :style="{ maskImage: `url(${section.iconSrc})`, WebkitMaskImage: `url(${section.iconSrc})` }" aria-hidden="true" />
            <AppIcon v-else :name="section.icon" :tone="props.activeSection === section.id ? 'white' : 'default'" class="h-6 w-6" />
            <span class="pointer-events-none absolute right-[55px] w-max px-[9px] py-1.5 rounded-lg text-white text-[11px] bg-[#1d4039] opacity-0 transition-opacity duration-150 group-hover:opacity-100 max-[700px]:hidden">{{ section.label }}</span>
        </button>
        <div class="h-[13px] w-[34px] bg-[linear-gradient(#dce5df,#dce5df)_center/100%_1px_no-repeat] max-[700px]:hidden" />
        <button type="button" class="relative grid size-[46px] h-12 place-items-center rounded-[14px] text-[#1d4039] transition-[color,background] duration-200 hover:text-white hover:bg-[#1d4039] focus:text-white focus:bg-[#1d4039] motion-reduce:transition-none max-[980px]:w-10 max-[700px]:w-[42px] max-[700px]:h-10" aria-label="Поделиться" @focus="shareFocused = true" @blur="shareFocused = false" @mouseenter="shareFocused = true" @mouseleave="shareFocused = false">
            <AppIcon name="share" :tone="shareFocused ? 'white' : 'default'" class="h-6 w-6" />
        </button>
    </nav>
</template>
