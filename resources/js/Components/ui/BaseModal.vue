<script setup>
defineProps({
    open: Boolean,
    title: String,
    width: { type: String, default: 'max-w-md' },
    height: { type: String, default: 'max-h-[90vh]' },
    zIndex: { type: String, default: 'z-50' },
})

defineEmits(['close'])
</script>

<template>
  <Teleport to="body">
    <div
      v-if="open"
      class="fixed inset-0 bg-black/50 flex items-center justify-center p-4"
      :class="zIndex"
    >
      <div
        class="bg-white rounded-3xl p-5 w-full overflow-y-auto hide-scrollbar"
        :class="[width, height]"
      >
        <h3 v-if="title" class="text-4xl font-black text-mx mb-3">{{ title }}</h3>
        <slot />
      </div>
    </div>
  </Teleport>
</template>