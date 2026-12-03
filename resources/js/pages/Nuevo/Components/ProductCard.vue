<script setup>
import { computed } from 'vue'
import BaseIcon from '@/Components/ui/BaseIcon.vue'

const props = defineProps({
    variant: {
        type: String,
        required: true,
        validator: (value) => ['tostinachos', 'frappes', 'chamoyadas', 'refrescos'].includes(value)
    },
    icon: {
        type: String,
        required: true
    },
    name: {
        type: String,
        required: true
    },
    price: {
        type: [String, Number],
        required: true
    }
})

const gradients = {
    tostinachos: 'bg-gradient-to-r from-amber-300 to-orange-400',
    frappes: 'bg-gradient-to-r from-pink-400 to-pink-600',
    chamoyadas: 'bg-gradient-to-r from-orange-300 to-orange-600',
    refrescos: 'bg-gradient-to-r from-yellow-200 to-amber-300'
}

const priceLabel = computed(() => {
    return typeof props.price === 'number'
        ? `$${props.price}`
        : props.price
})

const emit = defineEmits(['click'])
</script>

<template>
    <button
        type="button"
        @click="emit('click', $event)"
        class="w-full overflow-hidden rounded-3xl border border-pink-200 bg-white shadow-none hover:shadow-md text-left active:scale-[0.98] transition-all duration-200 cursor-pointer"
    >
        <div
            class="h-28 flex items-center justify-center text-white"
            :class="gradients[variant]"
        >
            <BaseIcon
                :name="icon"
                class="w-10 h-10"
            />
        </div>

        <div class="px-3 py-2.5">
            <h3 class="font-black text-sm text-stone-900">
                {{ name }}
            </h3>

            <p class="text-pink-600 font-black">
                Desde ${{ priceLabel }}
            </p>
        </div>
    </button>
</template>