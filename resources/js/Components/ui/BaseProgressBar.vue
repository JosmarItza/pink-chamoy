<script setup lang="ts">
import { computed } from 'vue'

const props = defineProps<{
    value: number | string   // ingredient.stock
    min?: number | string    // ingredient.min_stock
    label?: string
}>()

const num = (v: unknown) => {
    const n = Number(v)
    return Number.isFinite(n) ? n : 0
}

const stock = computed(() => num(props.value))
const min = computed(() => num(props.min))

// BAJO cuando stock <= min_stock (si no hay mínimo, nunca es bajo)
const isLow = computed(() => min.value > 0 && stock.value <= min.value)

// Ancho: min(100, stock / (min × 3) × 100)
// Sin mínimo (0): 100% si hay stock, 0% si no
const progress = computed(() => {
    if (min.value <= 0) return stock.value > 0 ? 100 : 0

    return Math.min(100, Math.max(0, (stock.value / (min.value * 3)) * 100))
})
</script>

<template>
    <div class="w-full min-w-0 mt-1">
        <div v-if="label || isLow" class="flex items-center justify-between mb-2 gap-2">
            <span v-if="label" class="text-sm font-bold text-stone-600 truncate">{{ label }}</span>

            <span
                v-if="isLow"
                class="ml-auto text-xs font-black text-orange-600 bg-orange-100 rounded-full px-2 py-0.5"
            >
                BAJO
            </span>
        </div>

        <div
            class="w-full h-2 overflow-hidden rounded-full bg-stone-200"
            role="progressbar"
            :aria-valuenow="Math.round(progress)"
            aria-valuemin="0"
            aria-valuemax="100"
        >
            <div
                class="h-full rounded-full transition-all duration-500 ease-in-out"
                :class="isLow ? 'bg-orange-500' : 'bg-emerald-500'"
                :style="{ width: `${progress}%` }"
            ></div>
        </div>
    </div>
</template>