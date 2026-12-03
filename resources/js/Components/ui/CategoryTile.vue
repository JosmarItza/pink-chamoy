<script setup>
import { computed } from 'vue'
import { categories } from '@/data/categories'
import BaseIcon from '@/Components/ui/BaseIcon.vue'

const props = defineProps({
    category: {
        type: String,
        required: true
    },
    display: {
        type: String,
        default: undefined,
        validator: (value) => ['icon', 'name', 'both'].includes(value)
    },
    iconSize: {
        type: Number,
        default: undefined
    }
})

const categoryData = computed(() =>
    Object.values(categories).find(
        item => item.icon === props.category
    )
)

const gradient = computed(() =>
    categoryData.value?.gradient ?? 'from-gray-300 to-gray-500'
)

const categoryName = computed(() =>
    categoryData.value?.name ?? props.category
)
</script>
<template>
    <div
        class="w-full h-full rounded-2xl bg-gradient-to-br text-white
               px-3 py-2 flex items-center justify-center gap-2 font-black"
        :class="gradient"
    >
        <BaseIcon
            v-if="display !== 'name'"
            :name="category"
            :size="iconSize ?? 24"
            class="shrink-0"
        />

        <span v-if="display === 'name' || display === 'both'">
            {{ categoryName }}
        </span>
    </div>
</template>