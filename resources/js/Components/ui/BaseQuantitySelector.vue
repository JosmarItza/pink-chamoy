<script setup lang="ts">
import BaseButton from '@/Components/ui/BaseButton.vue';

const props = withDefaults(defineProps<{
    modelValue: number
    min?: number
    max?: number
}>(), {
    min: 1,
    max: 99
})

const emit = defineEmits<{
    'update:modelValue': [value: number]
}>()

const disminuir = () => {
    if (props.modelValue > props.min) {
        emit('update:modelValue', props.modelValue - 1)
    }
}

const aumentar = () => {
    if (props.modelValue < props.max) {
        emit('update:modelValue', props.modelValue + 1)
    }
}
</script>

<template>
    <div class="flex items-center gap-2">
        <BaseButton
            icon="dash-lg"
            variant="secondary"
            class="!w-10 !h-10"
            :disabled="modelValue <= min"
            @click="disminuir"
        />

        <b class="w-6 text-center tabular-nums">
            {{ modelValue }}
        </b>

        <BaseButton
            icon="plus"
            icon-weight="font-black"
            icon-size="text-2xl"
            variant="secondary"
            class="!w-10 !h-10"
            :disabled="modelValue >= max"
            @click="aumentar"
        />
    </div>
</template>