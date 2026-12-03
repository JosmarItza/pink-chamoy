<script setup lang="ts">
import BaseIcon from './ui/BaseIcon.vue';
defineProps<{
  title: string
  value: string | number
  icon: string      // nombre de bootstrap-icons, ej. 'currency-dollar'
  color: string     // clase completa de Tailwind, ej. 'bg-mx'
  custom?: boolean
}>()
</script>

<template>
  <div class="rounded-3xl p-4 sm:p-5 text-white shadow-lg min-w-0" :class="color">
    <BaseIcon
        v-if="custom"
        :name="icon"
        class="w-7 h-7"
    />

    <i
        v-else
        :class="['bi bi-' + icon, 'text-2xl']"
    ></i>
    <div class="text-2xl sm:text-3xl font-black mt-1 truncate">{{ value }}</div>
    <div class="font-bold opacity-90">{{ title }}</div>
  </div>
</template>