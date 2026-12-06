<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import type { Plant, PlantComment, PlantGenus } from '@/entities/plant/model/types';
import { useAuthUser } from '@/entities/user/store/userStore';
import { AppIcon } from '@/shared/ui';
import CommentComposer from '@/features/comment/ui/CommentComposer.vue';
import PlantDetailNav from './PlantDetailNav.vue';
import PlantTagGroups from './PlantTagGroups.vue';

const props = defineProps<{
    genus: PlantGenus;
    plants: Plant[];
    initialPlantId?: number;
    commentSort?: 'newest' | 'oldest';
}>();
const emit = defineEmits<{ close: [] }>();
const { authUser } = useAuthUser();

const activeSection = ref('overview');
const activePlantId = ref<number | null>(props.initialPlantId ?? props.plants[0]?.id ?? null);
const activePlant = computed(() => props.plants.find((plant) => plant.id === activePlantId.value) ?? props.plants[0] ?? null);
watch(() => [props.initialPlantId, props.plants.map((plant) => plant.id).join(',')], () => {
    activePlantId.value = props.plants.some((plant) => plant.id === props.initialPlantId)
        ? props.initialPlantId ?? null
        : props.plants[0]?.id ?? null;
});
const name = computed(() => props.genus.name);
const latinName = computed(() => props.genus.subname || '');
const selectedPlantName = computed(() => activePlant.value?.name ?? name.value);
const description = computed(() => activePlant.value?.description || `${name.value} — род травянистых и полукустарниковых растений семейства Астровые. В ботанической литературе виды этого рода ценят за выразительный аромат, разнообразие форм и широкое применение.`);
const temperature = computed(() => activePlant.value?.temp_min != null && activePlant.value.temp_max != null
    ? `${activePlant.value.temp_min}–${activePlant.value.temp_max} °C`
    : '5–35 °C');
const relatedPlants = computed(() => props.plants.filter((plant) => plant.id !== activePlant.value?.id));
const locallyDeletedCommentIds = ref<Set<number>>(new Set());
const deletingCommentId = ref<number | null>(null);
const deleteCommentError = ref('');
const reactingCommentId = ref<number | null>(null);
const reactionErrorCommentId = ref<number | null>(null);
const reactionError = ref('');
const comments = computed(() => (activePlant.value?.comments ?? []).filter(
    (comment) => !locallyDeletedCommentIds.value.has(comment.id),
));

const selectedReaction = (comment: PlantComment): 'like' | 'dislike' | null => comment.user_reaction ?? null;

const reactionCount = (comment: PlantComment, type: 'like' | 'dislike'): number => comment.reaction_counts?.[type] ?? 0;

const toggleReaction = (comment: PlantComment, type: 'like' | 'dislike'): void => {
    if (!authUser.value || reactingCommentId.value !== null) return;

    reactingCommentId.value = comment.id;
    reactionErrorCommentId.value = comment.id;
    reactionError.value = '';
    router.post('/reaction', { comment_id: comment.id, reaction_type: type }, {
        preserveScroll: true,
        onError: (errors) => {
            const firstError = Object.values(errors)[0];
            reactionError.value = typeof firstError === 'string'
                ? firstError
                : 'Не удалось сохранить реакцию.';
        },
        onFinish: () => { reactingCommentId.value = null; },
    });
};

const deleteComment = (commentId: number): void => {
    if (deletingCommentId.value !== null) return;

    deletingCommentId.value = commentId;
    deleteCommentError.value = '';

    router.delete('/comment', {
        data: { comment: commentId },
        preserveScroll: true,
        onSuccess: () => {
            locallyDeletedCommentIds.value = new Set([...locallyDeletedCommentIds.value, commentId]);
        },
        onError: () => {
            deleteCommentError.value = 'Не удалось удалить комментарий. Попробуйте ещё раз.';
        },
        onFinish: () => {
            deletingCommentId.value = null;
        },
    });
};

const selectPlant = (plant: Plant): void => {
    activePlantId.value = plant.id;
};

const commentDate = (date: string | null): string => date
    ? new Intl.DateTimeFormat('ru-RU', { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(date))
    : '';

const changeCommentSort = (event: Event): void => {
    if (!activePlant.value) return;

    const sort = (event.target as HTMLSelectElement).value;

    router.get(`/plant/${activePlant.value.id}`, { comment_sort: sort }, {
        preserveScroll: true,
    });
};

const scrollTo = (id: string): void => {
    activeSection.value = id;
    document.getElementById(`plant-${id}`)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
};

const updateActiveSection = (): void => {
    const ids = ['overview', 'recipes', 'similar', 'comments'];
    const nearest = ids
        .map((id) => ({ id, top: document.getElementById(`plant-${id}`)?.getBoundingClientRect().top ?? Infinity }))
        .filter((section) => section.top < window.innerHeight * 0.55)
        .at(-1);

    if (nearest) activeSection.value = nearest.id;
};

onMounted(() => window.addEventListener('scroll', updateActiveSection, { passive: true }));
onUnmounted(() => window.removeEventListener('scroll', updateActiveSection));
</script>

<template>
    <main class="plant-detail-page">
        <div class="plant-detail-shell">
            <aside class="plant-detail-gallery" aria-label="Растения этого рода">
                <button class="plant-detail-back" type="button" @click="emit('close')">
                    <AppIcon name="chevron" class="rotate-180" /> Назад к каталогу
                </button>
                <div class="plant-detail-gallery__title">
                    <span class="plant-detail-kicker">Растения рода</span>
                    <h1>{{ name }}</h1>
                    <p>{{ latinName }}</p>
                </div>
                <div class="plant-detail-current-image">
                    <img v-if="activePlant?.image_url" :src="activePlant.image_url" :alt="activePlant.name" />
                    <AppIcon v-else name="leaf" class="h-20 w-20" />
                </div>
                <p class="plant-detail-selector-count">{{ plants.length }} {{ plants.length === 1 ? 'растение' : 'растений' }} в этом роде</p>
                <div v-if="plants.length" class="plant-detail-plant-list">
                    <button
                        v-for="(plant, index) in plants"
                        :key="plant.id"
                        type="button"
                        class="plant-detail-plant-option"
                        :class="{ 'plant-detail-plant-option--active': activePlant?.id === plant.id }"
                        :aria-pressed="activePlant?.id === plant.id"
                        @click="selectPlant(plant)"
                    >
                        <span class="plant-detail-plant-option__index">{{ String(index + 1).padStart(2, '0') }}</span>
                        <span class="plant-detail-plant-option__image">
                            <img v-if="plant.image_url" :src="plant.image_url" :alt="''" />
                            <AppIcon v-else name="leaf" />
                        </span>
                        <span class="plant-detail-plant-option__copy">
                            <strong>{{ plant.name }}</strong>
                            <small>{{ latinName }}</small>
                        </span>
                        <AppIcon name="chevron" class="plant-detail-plant-option__arrow" />
                    </button>
                </div>
                <div v-else class="plant-detail-panel plant-detail-empty">
                    <AppIcon name="leaf" class="h-8 w-8" />
                    <p>Пока нет растений этого рода.</p>
                </div>
            </aside>

            <div class="plant-detail-content">
                <PlantDetailNav :active-section="activeSection" @navigate="scrollTo" />

                <div class="plant-detail-sections">
                    <section id="plant-overview" class="plant-detail-section">
                        <div class="plant-detail-panel plant-detail-intro">
                            <div class="plant-detail-heading-row">
                                <div>
                                    <p class="plant-detail-eyebrow">Знакомство с растением</p>
                                    <h2>{{ selectedPlantName }}</h2>
                                </div>
                                <button type="button" class="plant-detail-favorite" aria-label="Добавить в избранное">
                                    <AppIcon name="heartLine" class="h-6 w-6" />
                                    <span>{{ activePlant?.favorites_count ?? 0 }}</span>
                                </button>
                            </div>
                            <p class="plant-detail-copy">{{ description }}</p>
                        </div>

                        <div class="plant-detail-facts">
                            <article class="plant-detail-fact plant-detail-fact--blue">
                                <AppIcon name="water" /><strong>{{ activePlant?.watering_frequency || '1–2 раза в неделю' }}</strong><span>Полив</span>
                            </article>
                            <article class="plant-detail-fact plant-detail-fact--rose">
                                <AppIcon name="thermo" /><strong>{{ temperature }}</strong><span>Температура</span>
                            </article>
                            <article class="plant-detail-fact">
                                <AppIcon name="sun" /><strong>{{ activePlant?.sunlight || 'Астровые' }}</strong><span>Семейство</span>
                            </article>
                            <article class="plant-detail-fact plant-detail-fact--muted">
                                <AppIcon name="ruler" /><strong>{{ activePlant?.height ? `${activePlant.height} см` : 'Солнце / полутень' }}</strong><span>Условия роста</span>
                            </article>
                        </div>

                        <PlantTagGroups :tags="activePlant?.tags ?? []" />

                        <div class="plant-detail-panel plant-detail-usage">
                            <p class="plant-detail-eyebrow">Как использовать</p>
                            <h3>Сбор и уход</h3>
                            <div class="plant-detail-usage__grid">
                                <div><h4>Сбор</h4><p>{{ activePlant?.collection || 'Собирайте верхушки и листья в период цветения. Выбирайте чистые места вдали от дорог.' }}</p></div>
                                <div><h4>Подготовка</h4><p>{{ activePlant?.preparation || 'Бережно переберите сырьё и разложите тонким слоем в сухом, хорошо проветриваемом месте.' }}</p></div>
                                <div><h4>Сушка</h4><p>{{ activePlant?.drying || 'Сушите небольшими пучками в тени, избегая прямых солнечных лучей.' }}</p></div>
                                <div><h4>Хранение</h4><p>{{ activePlant?.storage || 'Храните сухое сырьё в бумажном пакете или стеклянной банке в тёмном месте.' }}</p></div>
                            </div>
                            <div class="plant-detail-note"><AppIcon name="leaf" /><span>{{ activePlant?.readiness_check || 'Готовое сырьё легко ломается и сохраняет естественный аромат.' }}</span></div>
                        </div>
                    </section>

                    <section id="plant-recipes" class="plant-detail-section">
                        <div class="plant-detail-panel plant-detail-panel--section">
                            <div class="plant-detail-section-heading"><div><p class="plant-detail-eyebrow">Идеи и инструкции</p><h2>Рецепты</h2></div><span class="plant-detail-count">03</span></div>
                            <div class="plant-detail-recipe-grid">
                                <article v-for="recipe in ['Ароматный настой', 'Травяной сбор', 'Саше для дома']" :key="recipe" class="plant-recipe-card">
                                    <div class="plant-recipe-card__art"><AppIcon name="leaf" /></div>
                                    <p class="plant-detail-eyebrow">Подборка · 15 минут</p><h3>{{ recipe }}</h3><span>Открыть рецепт <AppIcon name="chevron" /></span>
                                </article>
                            </div>
                        </div>
                    </section>

                    <section id="plant-similar" class="plant-detail-section">
                        <div class="plant-detail-panel plant-detail-panel--section">
                            <div class="plant-detail-section-heading"><div><p class="plant-detail-eyebrow">В той же коллекции</p><h2>Похожие растения</h2></div><button type="button" class="plant-detail-text-link">Смотреть все <AppIcon name="chevron" /></button></div>
                            <div class="plant-related-grid">
                                <article v-for="(related, index) in relatedPlants" :key="related.id" class="plant-related-card">
                                    <span class="plant-related-card__number">0{{ index + 1 }}</span>
                                    <img v-if="related.image_url" :src="related.image_url" :alt="related.name" />
                                    <AppIcon v-else name="leaf" class="plant-related-card__fallback" />
                                    <h3>{{ related.name }}</h3><p>{{ latinName }}</p>
                                </article>
                                <p v-if="relatedPlants.length === 0" class="plant-detail-empty-related">Других растений в этом роде пока нет.</p>
                            </div>
                        </div>
                    </section>

                    <section id="plant-comments" class="plant-detail-section">
                        <div class="plant-detail-panel plant-detail-panel--section">
                            <div class="plant-detail-section-heading">
                                <div><p class="plant-detail-eyebrow">Опыт сообщества</p><h2>Комментарии</h2></div>
                                <div class="plant-comment-tools">
                                    <label class="sr-only" for="plant-comment-sort">Сортировка комментариев</label>
                                    <select id="plant-comment-sort" :value="commentSort ?? 'newest'" @change="changeCommentSort">
                                        <option value="newest">Сначала новые</option>
                                        <option value="oldest">Сначала старые</option>
                                    </select>
                                    <span class="plant-detail-count">{{ comments.length }}</span>
                                </div>
                            </div>
                            <article v-for="comment in comments" :key="comment.id" class="plant-comment">
                                <span class="plant-comment__avatar">{{ (comment.user?.name || comment.user?.username || 'С').slice(0, 1) }}</span>
                                <div class="plant-comment__body">
                                    <div class="plant-comment__heading">
                                        <h3>{{ comment.user?.name || comment.user?.username || 'Садовод' }} <small v-if="comment.created_at">· {{ commentDate(comment.created_at) }}</small></h3>
                                        <button
                                            v-if="authUser && comment.user?.id === authUser.id"
                                            type="button"
                                            class="plant-comment__delete"
                                            :disabled="deletingCommentId !== null"
                                            @click="deleteComment(comment.id)"
                                        >
                                            {{ deletingCommentId === comment.id ? 'Удаление…' : 'Удалить' }}
                                        </button>
                                    </div>
                                    <p>{{ comment.content }}</p>
                                    <div class="plant-comment__reactions" aria-label="Реакции">
                                        <button type="button" :aria-pressed="selectedReaction(comment) === 'like'" :disabled="!authUser || reactingCommentId !== null" @click="toggleReaction(comment, 'like')">
                                            <span aria-hidden="true">↑</span>{{ reactionCount(comment, 'like') }}
                                        </button>
                                        <button type="button" :aria-pressed="selectedReaction(comment) === 'dislike'" :disabled="!authUser || reactingCommentId !== null" @click="toggleReaction(comment, 'dislike')">
                                            <span aria-hidden="true">↓</span>{{ reactionCount(comment, 'dislike') }}
                                        </button>
                                    </div>
                                    <p v-if="reactionError && reactionErrorCommentId === comment.id" class="plant-comment__error" role="alert">{{ reactionError }}</p>
                                </div>
                            </article>
                            <p v-if="deleteCommentError" class="plant-comment__error" role="alert">{{ deleteCommentError }}</p>
                            <p v-if="comments.length === 0" class="py-5 text-sm text-[#73827d]">
                                У этого растения пока нет комментариев.
                            </p>
                            <CommentComposer
                                v-if="activePlant"
                                entity-type="plant"
                                :entity-id="activePlant.id"
                            />
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </main>
</template>
