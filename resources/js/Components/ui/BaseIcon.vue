<script setup lang="ts">
import { icons } from '@/icons';

defineOptions({ inheritAttrs: false });

withDefaults(defineProps<{
    name: string;
    size?: string | number;
    strokeWidth?: number;
}>(), {
    size: 24,
    strokeWidth: 2,
});
</script>

<template>
    <svg
        v-if="icons[name]"
        v-bind="$attrs"
        xmlns="http://www.w3.org/2000/svg"
        :width="size"
        :height="size"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        :stroke-width="strokeWidth"
        stroke-linecap="round"
        stroke-linejoin="round"
        aria-hidden="true"
        v-html="icons[name]"
    />
</template>