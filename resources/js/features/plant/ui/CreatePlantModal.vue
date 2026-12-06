<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import type { Plant } from '@/entities/plant';

type GenusOption = {
    id: number;
    name: string;
    subname?: string;
};

type TagGroups = Record<string, {
    id: number;
    name: string;
}[]>;

const props = defineProps<{
    genera: GenusOption[];
    tags: TagGroups;
    plant?: Plant | null;
}>();

const emit = defineEmits<{
    close: [];
}>();

const form = useForm({
    genus_id: props.plant?.genus_id ?? null as number | null,
    name: props.plant?.name ?? '',
    image: null as File | null,
    description: props.plant?.description ?? '',
    tag_ids: props.plant?.tags?.map(({ id }) => id) ?? [] as number[],
});
const imagePreview = ref<string | null>(props.plant?.image_url ?? null);

const tagsByCategory = computed(() => {
    return Object.entries(props.tags);
});

const close = (): void => emit('close');

const chooseImage = (event: Event): void => {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0] ?? null;

    if (imagePreview.value?.startsWith('blob:')) URL.revokeObjectURL(imagePreview.value);
    form.image = file;
    imagePreview.value = file ? URL.createObjectURL(file) : props.plant?.image_url ?? null;
};

const handleKeydown = (event: KeyboardEvent): void => {
    if (event.key === 'Escape' && !form.processing) close();
};

const submit = (): void => {
    const options = { preserveScroll: true, forceFormData: true, onSuccess: close };

    if (props.plant) {
        form.transform((data) => ({ ...data, _method: 'put' }))
            .post(`/admin/plants/${props.plant.id}`, options);
    } else {
        form.post('/admin/plants', options);
    }
};

onMounted(() => window.addEventListener('keydown', handleKeydown));
onBeforeUnmount(() => {
    window.removeEventListener('keydown', handleKeydown);
    if (imagePreview.value?.startsWith('blob:')) URL.revokeObjectURL(imagePreview.value);
});
</script>

<template>
    <div
        class="fixed inset-0 z-50 flex items-center justify-center bg-[#10251f]/45 p-4 backdrop-blur-sm"
        @click.self="close"
    >
        <section
            role="dialog"
            aria-modal="true"
            aria-labelledby="create-plant-title"
            class="max-h-[min(90dvh,900px)] w-full max-w-2xl overflow-y-auto rounded-3xl bg-white p-5 text-[#203f39] shadow-2xl sm:p-8"
        >
            <header class="mb-6 flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-medium uppercase tracking-[0.14em] text-[#78928a]">Каталог</p>
                    <h2 id="create-plant-title" class="mt-1 text-2xl font-semibold">
                        {{ props.plant ? 'Редактирование растения' : 'Новое растение' }}
                    </h2>
                </div>
                <button
                    type="button"
                    aria-label="Закрыть окно"
                    class="grid h-10 w-10 shrink-0 place-items-center rounded-full text-xl text-[#52736b] transition hover:bg-[#f1f5f3] disabled:opacity-50"
                    :disabled="form.processing"
                    @click="close"
                >
                    ×
                </button>
            </header>

            <form class="space-y-5" @submit.prevent="submit">
                <label class="block">
                    <span class="mb-2 block text-sm font-medium">Род <span class="text-red-600">*</span></span>
                    <select
                        v-model="form.genus_id"
                        required
                        class="min-h-12 w-full rounded-2xl border border-[#cbd8d3] bg-white px-4 text-sm outline-none transition focus:border-[#21483f] focus:ring-2 focus:ring-[#21483f]/15"
                    >
                        <option :value="null" disabled>Выберите род</option>
                        <option v-for="genus in props.genera" :key="genus.id" :value="genus.id">
                            {{ genus.name }}
                        </option>
                    </select>
                    <span v-if="form.errors.genus_id" class="mt-1 block text-sm text-red-600">
                        {{ form.errors.genus_id }}
                    </span>
                </label>

                <label class="block">
                    <span class="mb-2 block text-sm font-medium">Название <span class="text-red-600">*</span></span>
                    <input
                        v-model="form.name"
                        required
                        minlength="3"
                        maxlength="50"
                        autocomplete="off"
                        placeholder="Например, Мелисса лекарственная"
                        class="min-h-12 w-full rounded-2xl border border-[#cbd8d3] px-4 text-sm outline-none transition placeholder:text-[#9aa9a4] focus:border-[#21483f] focus:ring-2 focus:ring-[#21483f]/15"
                    >
                    <span v-if="form.errors.name" class="mt-1 block text-sm text-red-600">
                        {{ form.errors.name }}
                    </span>
                </label>

                <div>
                    <label class="block">
                        <span class="mb-2 block text-sm font-medium">Изображение растения</span>
                        <input
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            class="block w-full rounded-2xl border border-[#cbd8d3] bg-white p-3 text-sm file:mr-3 file:rounded-xl file:border-0 file:bg-[#eaf2ef] file:px-3 file:py-2 file:text-[#21483f]"
                            @change="chooseImage"
                        >
                    </label>
                    <img
                        v-if="imagePreview"
                        :src="imagePreview"
                        alt="Предпросмотр изображения растения"
                        class="mt-3 h-32 w-32 rounded-2xl object-cover"
                    >
                    <span v-if="form.errors.image" class="mt-1 block text-sm text-red-600">
                        {{ form.errors.image }}
                    </span>
                </div>

                <label class="block">
                    <span class="mb-2 block text-sm font-medium">Описание</span>
                    <textarea
                        v-model="form.description"
                        maxlength="500"
                        rows="4"
                        placeholder="Краткое описание растения"
                        class="w-full resize-y rounded-2xl border border-[#cbd8d3] px-4 py-3 text-sm outline-none transition placeholder:text-[#9aa9a4] focus:border-[#21483f] focus:ring-2 focus:ring-[#21483f]/15"
                    />
                    <span v-if="form.errors.description" class="mt-1 block text-sm text-red-600">
                        {{ form.errors.description }}
                    </span>
                </label>

                <fieldset class="space-y-3">
                    <legend class="text-sm font-medium">Теги</legend>
                    <p v-if="!Object.keys(props.tags).length" class="text-sm text-[#71827d]">
                        Теги пока не переданы.
                    </p>
                    <div v-for="[category, categoryTags] in tagsByCategory" :key="category">
                        <h3 class="mb-2 text-sm text-[#71827d]">{{ category }}</h3>
                        <div class="flex flex-wrap gap-2">
                            <label
                                v-for="tag in categoryTags"
                                :key="tag.id"
                                class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-[#d6e1dd] px-3 py-2 text-sm transition has-[:checked]:border-[#21483f] has-[:checked]:bg-[#eaf2ef]"
                            >
                                <input v-model="form.tag_ids" type="checkbox" :value="tag.id" class="accent-[#21483f]">
                                {{ tag.name }}
                            </label>
                        </div>
                    </div>
                    <span v-if="form.errors.tag_ids" class="block text-sm text-red-600">
                        {{ form.errors.tag_ids }}
                    </span>
                </fieldset>

                <footer class="flex flex-col-reverse gap-3 border-t border-[#e7eeeb] pt-5 sm:flex-row sm:justify-end">
                    <button
                        type="button"
                        class="min-h-11 rounded-2xl border border-[#cbd8d3] px-5 text-sm font-medium transition hover:bg-[#f5f7f6] disabled:opacity-50"
                        :disabled="form.processing"
                        @click="close"
                    >
                        Отмена
                    </button>
                    <button
                        type="submit"
                        class="min-h-11 rounded-2xl bg-[#21483f] px-6 text-sm font-medium text-white transition hover:bg-[#2a6a61] disabled:cursor-wait disabled:opacity-60"
                        :disabled="form.processing || !props.genera.length"
                    >
                        {{ form.processing ? 'Сохранение…' : props.plant ? 'Сохранить изменения' : 'Создать растение' }}
                    </button>
                </footer>
            </form>
        </section>
    </div>
</template>
