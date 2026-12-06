<script setup lang="ts">
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';

type FlashMessages = { success?: string | null; error?: string | null };
const page = usePage();
const flash = computed(() => (page.props as typeof page.props & { flash?: FlashMessages }).flash);
const message = ref('');
const kind = ref<'success' | 'error'>('success');
let timer: ReturnType<typeof setTimeout> | undefined;

const dismiss = (): void => {
    message.value = '';
    if (timer) clearTimeout(timer);
};

watch(flash, (value) => {
    const text = value?.success || value?.error;
    if (!text) return;

    kind.value = value?.error ? 'error' : 'success';
    message.value = text;
    if (timer) clearTimeout(timer);
    timer = setTimeout(dismiss, 4000);
}, { immediate: true });

onBeforeUnmount(() => { if (timer) clearTimeout(timer); });
</script>

<template>
    <Transition name="toast">
        <div v-if="message" class="toast-message" :class="`toast-message--${kind}`" :role="kind === 'error' ? 'alert' : 'status'" aria-live="polite">
            <span class="toast-message__icon" aria-hidden="true">{{ kind === 'success' ? '✓' : '!' }}</span>
            <span class="toast-message__text">{{ message }}</span>
            <button type="button" class="toast-message__close" aria-label="Закрыть уведомление" @click="dismiss">×</button>
        </div>
    </Transition>
</template>

<style scoped>
.toast-message{position:fixed;z-index:100;top:20px;right:20px;display:flex;width:min(420px,calc(100vw - 32px));align-items:center;gap:12px;padding:14px 15px;border:1px solid #cce2d8;border-radius:16px;background:#fff;color:#203f39;box-shadow:0 12px 36px #18352e24}.toast-message--success .toast-message__icon{background:#e2f2e9;color:#176a49}.toast-message--error{border-color:#f0d0d0}.toast-message--error .toast-message__icon{background:#fae7e7;color:#b52f35}.toast-message__icon{display:grid;width:30px;height:30px;flex:0 0 30px;place-items:center;border-radius:50%;font-weight:700}.toast-message__text{flex:1;font-size:14px;line-height:1.4}.toast-message__close{width:28px;height:28px;border:0;border-radius:50%;background:transparent;color:#71827d;font-size:22px;cursor:pointer}.toast-message__close:hover{background:#f1f5f3}.toast-enter-active,.toast-leave-active{transition:opacity .2s ease,transform .2s ease}.toast-enter-from,.toast-leave-to{opacity:0;transform:translateY(-8px)}
</style>
