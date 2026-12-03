<script setup lang="ts">
defineProps<{
    placeholder?: string
    icon?: string
}>()

const model = defineModel<string>()
</script>

<template>
    <div class="relative">
        <span
            v-if="icon"
            class="absolute left-4 top-1/2 -translate-y-1/2"
        >
            <i :class="['bi bi-' + icon, 'text-xl text-[#9CA3AF]']"></i>
        </span>

        <input
            v-model="model"
            type="text"
            :placeholder="placeholder"
            autocapitalize="none"
            class="w-full rounded-2xl border-2 border-rp px-4 py-3 text-lg font-bold text-black bg-white outline-none focus:border-mx placeholder:!text-[#9CA3AF] !pl-12"
        />
    </div>
</template>