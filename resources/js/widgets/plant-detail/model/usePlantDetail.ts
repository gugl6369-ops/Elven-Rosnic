import { computed, onMounted, onUnmounted, ref, watch } from 'vue';
import type { Plant, PlantGenus } from '@/entities/plant';
import { selectPlant } from '@/entities/plant';
import { useFavoriteToggle } from '@/features/favorite';

export type PlantDetailProps = {
    genus: PlantGenus;
    plants: Plant[];
    initialPlantId?: number;
    commentSort?: 'newest' | 'oldest';
};

const descriptionFallback = (name: string) =>
    `${name} — род травянистых и полукустарниковых растений семейства Астровые. В ботанической литературе виды этого рода ценят за выразительный аромат, разнообразие форм и широкое применение.`;

export const usePlantDetail = (props: PlantDetailProps) => {
    const { processing: favoriteProcessing, toggle: toggleFavorite } = useFavoriteToggle();
    const activeSection = ref('overview');
    const activePlantId = ref<number | null>(props.initialPlantId ?? props.plants[0]?.id ?? null);

    const activePlant = computed(() =>
        props.plants.find(({ id }) => id === activePlantId.value) ?? props.plants[0] ?? null,
    );
    watch(() => [props.initialPlantId, ...props.plants.map(({ id }) => id)], () => {
        activePlantId.value = props.plants.some(({ id }) => id === props.initialPlantId)
            ? props.initialPlantId ?? null
            : props.plants[0]?.id ?? null;
    });

    const name = computed(() => props.genus.name);
    const latinName = computed(() => props.genus.subname || '');
    const selectedPlantName = computed(() => activePlant.value?.name ?? name.value);
    const description = computed(() => activePlant.value?.description || descriptionFallback(name.value));
    const temperature = computed(() => {
        const { temp_min, temp_max } = activePlant.value ?? {};
        return temp_min != null && temp_max != null ? `${temp_min}–${temp_max} °C` : '5–35 °C';
    });
    const relatedPlants = computed(() => props.plants.filter(({ id }) => id !== activePlant.value?.id));
    const select = (plant: Plant) => plant.id !== activePlant.value?.id && selectPlant(plant.id);
    const togglePlantFavorite = () => activePlant.value && toggleFavorite(activePlant.value, 'plant');
    const scrollTo = (id: string) => {
        activeSection.value = id;
        document.getElementById(`plant-${id}`)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };
    const updateSection = () => {
        const section = ['overview', 'recipes', 'similar', 'comments'].filter((id) =>
            (document.getElementById(`plant-${id}`)?.getBoundingClientRect().top ?? Infinity) < window.innerHeight * 0.55,
        ).at(-1);
        if (section) activeSection.value = section;
    };

    onMounted(() => window.addEventListener('scroll', updateSection, { passive: true }));
    onUnmounted(() => window.removeEventListener('scroll', updateSection));

    return {
        activeSection, activePlant, name, latinName, selectedPlantName, description, temperature,
        relatedPlants, select, scrollTo, togglePlantFavorite, favoriteProcessing,
    };
};
