<script setup lang="ts">
defineProps({
    label: { type: String, default: '' }
})
</script>

<template>
    <div class="rounded-2xl bg-orange-50 border-2 border-ch text-ch font-bold p-3 flex items-center gap-2">
        <i class="bi bi-exclamation-triangle shrink-0"></i>
        <span>{{ label }}<slot /></span>
    </div>
</template>