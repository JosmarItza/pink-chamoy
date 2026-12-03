<script setup lang="ts">
import AppNavbar from '@/Components/Layout/AppNavbar.vue'
</script>

<template>
  <div class="flex flex-col md:flex-row h-[100dvh] font-sans">
    <AppNavbar />
    <main class="flex-1 min-w-0 min-h-0 p-4 bg-cr overflow-y-auto scrollbar-none">
      <slot />
    </main>
  </div>
</template>