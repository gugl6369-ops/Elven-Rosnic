<script setup lang="ts">
import { computed, ref } from 'vue';
import eyeIcon from '@/assets/icons/eye.svg';
import eyeOffIcon from '@/assets/icons/eye-off.svg';

interface IProps {
    error?: string | boolean;
    disabled?: boolean;
    label: string;
    placeholder: string;
    type?: string;
    required?: boolean;
    autocomplete?: string;
    minlength?: number;
    maxlength?: number;
    prefix?: string;
    prefixClass?: string;
}

const props = withDefaults(defineProps<IProps>(), {
    type: 'text',
    disabled: false,
    error: undefined,
    placeholder: '',
});

const emit = defineEmits<{
    blur: [];
    input: [];
}>();

const model = defineModel<string>();
const check = ref<boolean>(false);

const checkType = computed(() => props.type === 'password' && check.value ? 'text' : props.type);
</script>

<template>
    <label class="flex flex-col gap-3 w-full">
        <span class="text-sm text-[#444444]">
            {{ label }}
        </span>
        <div
            class="relative w-full border-2 rounded-[18px]"
            :class="error ? 'border-red-600' : 'border-[#21483f]'"
        >
            <span v-if="prefix" class="pointer-events-none absolute top-1/2 left-4 -translate-y-1/2 whitespace-nowrap text-xs text-[#78928a]">{{ prefix }}</span>
            <input
                v-model="model"
                :type="checkType"
                :required="required"
                :autocomplete="autocomplete"
                :minlength="minlength"
                :maxlength="maxlength"
                :placeholder="placeholder"
                :disabled="disabled"
                class="h-[44px] w-full rounded-[18px] bg-white text-sm text-[#203f39] outline-none transition"
                :class="prefix ? [prefixClass || 'pl-32', 'pr-4'] : 'px-4'"
                @blur="emit('blur')"
                @input="emit('input')"
            />
            <button
                v-if="type === 'password'"
                type="button"
                class="absolute right-4 top-1/2 -translate-y-1/2 text-[#78928a]"
                aria-label="Показать пароль"
                @click="check = !check"
            >
                <img :src="check ? eyeOffIcon : eyeIcon" class="h-5 w-5 object-contain" alt="" aria-hidden="true">
            </button>
        </div>
        <span
            v-if="typeof error === 'string' && error"
            class="text-sm text-red-600"
        >
            {{ error }}
        </span>
    </label>
</template>
