<script setup lang="ts">
import BaseToast from '@/Components/ui/BaseToast.vue'
defineProps<{title: string, description?: string}>()
</script>

<template>
  <div class="flex items-center justify-between flex-wrap gap-3 mb-4">
    <div>
      <h1 class="text-3xl font-black text-mx">{{ title }}</h1>
      <p v-if="description" class="font-bold text-stone-500">{{ description }}</p>
    </div>
    <slot />
  </div>
  <BaseToast />
</template>