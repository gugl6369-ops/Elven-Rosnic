<script setup lang="ts">
defineProps<{
    name: 'gear' | 'pencil' | 'tiktok' | 'vk' | 'telegram' | 'swap' | 'leaf' | 'trash' | 'grip' | 'plus' | 'save' | 'heart' | 'heartLine' | 'pin' | 'share' | 'comment' | 'chevron' | 'water' | 'sun' | 'thermo' | 'ruler';
}>();
</script>

<template>
    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" aria-hidden="true">
        <template v-if="name === 'gear'">
            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8" />
            <path
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                d="M12 3v2.2M12 18.8V21M3 12h2.2M18.8 12H21M5.6 5.6l1.6 1.6M16.8 16.8l1.6 1.6M18.4 5.6l-1.6 1.6M7.2 16.8l-1.6 1.6"
            />
        </template>
        <template v-else-if="name === 'pencil'">
            <path
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M14.5 5.5 18.5 9.5 M4 20 8.2 19.1 19.2 8.1 C19.8 7.5 19.8 6.5 19.2 5.9 L18.1 4.8 C17.5 4.2 16.5 4.2 15.9 4.8 L4.9 15.8 Z"
            />
        </template>
        <template v-else-if="name === 'tiktok'">
            <path
                fill="currentColor"
                d="M14 4c.4 2.4 1.8 4 4.2 4.3v2.4c-1.4 0-2.7-.4-3.8-1.2v5.4a5.6 5.6 0 1 1-5.6-5.6c.3 0 .6 0 .9.1v2.6a3 3 0 1 0 2.1 2.9V4H14Z"
            />
        </template>
        <template v-else-if="name === 'vk'">
            <path
                fill="currentColor"
                d="M5 7.5h2.3c.1 3.3 1.5 5.2 2.7 5.2V7.5h2.2v3.2c1.1-.1 2.2-1.6 2.6-3.2h2.2c-.3 1.3-1.2 2.8-2 3.6.9.5 2 1.7 2.5 3.4h-2.4c-.4-1.2-1.3-2.1-2.6-2.2v2.2H12c-3.6 0-6.3-2.5-7-6.5Z"
            />
        </template>
        <template v-else-if="name === 'swap'">
            <path
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M7 7h10M14 4l3 3-3 3M17 17H7M10 14l-3 3 3 3"
            />
        </template>
        <template v-else-if="name === 'leaf'">
            <path
                fill="currentColor"
                d="M19 5C13 6 8 10 7 16c2-1 4-1 6 0-1-3 0-6 2-8 1 3 1 5 0 8 3-1 5-3 6-6-2 0-3.5-.4-5-1.5C17 7 18 6 19 5Z"
            />
        </template>
        <template v-else-if="name === 'trash'">
            <path
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M5 7h14M9 7V5h6v2M8 7l1 12h6l1-12"
            />
        </template>
        <template v-else-if="name === 'grip'">
            <circle cx="9" cy="7" r="1.15" fill="currentColor" />
            <circle cx="15" cy="7" r="1.15" fill="currentColor" />
            <circle cx="9" cy="12" r="1.15" fill="currentColor" />
            <circle cx="15" cy="12" r="1.15" fill="currentColor" />
            <circle cx="9" cy="17" r="1.15" fill="currentColor" />
            <circle cx="15" cy="17" r="1.15" fill="currentColor" />
        </template>
        <template v-else-if="name === 'plus'">
            <path stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M12 6v12M6 12h12" />
        </template>
        <template v-else-if="name === 'save'">
            <path
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linejoin="round"
                d="M6 4h9l3 3v13H6V4Z"
            />
            <path stroke="currentColor" stroke-width="1.8" d="M8 4v5h7M8 20v-6h8v6" />
        </template>
        <template v-else-if="name === 'heart'">
            <path
                fill="currentColor"
                d="M12 19.2s-6.2-3.8-6.2-8.1A3.5 3.5 0 0 1 12 8.2a3.5 3.5 0 0 1 6.2 2.9c0 4.3-6.2 8.1-6.2 8.1Z"
            />
        </template>
        <template v-else-if="name === 'pin'">
            <path
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linejoin="round"
                d="M12 21s6-5.1 6-10a6 6 0 1 0-12 0c0 4.9 6 10 6 10Z"
            />
            <circle cx="12" cy="11" r="2" stroke="currentColor" stroke-width="1.8" />
        </template>
        <template v-else-if="name === 'share'">
            <circle cx="6.5" cy="12" r="2" stroke="currentColor" stroke-width="1.8" />
            <circle cx="17" cy="6.5" r="2" stroke="currentColor" stroke-width="1.8" />
            <circle cx="17" cy="17.5" r="2" stroke="currentColor" stroke-width="1.8" />
            <path stroke="currentColor" stroke-width="1.8" d="m8.3 11 6.8-3.6M8.3 13l6.8 3.6" />
        </template>
        <template v-else-if="name === 'comment'">
            <path
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linejoin="round"
                d="M6 16.5 4.5 20l4-1.8A8 8 0 1 0 6 16.5Z"
            />
        </template>
        <template v-else-if="name === 'heartLine'">
            <path
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linejoin="round"
                d="M12 18.5s-5.6-3.4-5.6-7.3A3.2 3.2 0 0 1 12 8.4a3.2 3.2 0 0 1 5.6 2.8c0 3.9-5.6 7.3-5.6 7.3Z"
            />
        </template>
        <template v-else-if="name === 'water'">
            <path
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linejoin="round"
                d="M12 4s5 5.2 5 8.2a5 5 0 0 1-10 0C7 9.2 12 4 12 4Z"
            />
        </template>
        <template v-else-if="name === 'sun'">
            <circle cx="12" cy="12" r="3.2" stroke="currentColor" stroke-width="1.8" />
            <path stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M12 4.5V3M12 21v-1.5M4.5 12H3M21 12h-1.5M6.4 6.4 5.3 5.3M18.7 18.7l-1.1-1.1M17.6 6.4l1.1-1.1M5.3 18.7l1.1-1.1" />
        </template>
        <template v-else-if="name === 'thermo'">
            <path stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M10 13.5V6.5a2 2 0 1 1 4 0v7a3.2 3.2 0 1 1-4 0Z" />
        </template>
        <template v-else-if="name === 'ruler'">
            <path stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M5 19 19 5M8 16l1.5 1.5M11 13l1.5 1.5M14 10l1.5 1.5" />
        </template>
        <template v-else-if="name === 'chevron'">
            <path stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6" />
        </template>
        <template v-else>
            <path
                fill="currentColor"
                d="M19.5 6.4 4.8 11.2c-1 .4-1 1 .2 1.3l3.8 1.2 1.4 4.4c.2.5.1.7.6.7.3 0 .5-.1.7-.4l2-2 4.1 3c.8.4 1.3.2 1.5-.7l2.7-11.2c.3-1.1-.4-1.6-1.3-1.1Zm-3.2 2.3-6.4 5.8-.3 2.4-.9-3 7.6-5.2Z"
            />
        </template>
    </svg>
</template>
