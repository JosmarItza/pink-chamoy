<script setup lang="ts">
import { computed } from 'vue'

interface SelectOption {
  label: string
  value: string | number
  disabled?: boolean
}

const props = withDefaults(defineProps<{
  label?: string
  placeholder?: string
  options: SelectOption[]
  error?: string
  required?: boolean
  defaultValue?: string | number
  modelValue?: string | number | null
  disabled?: boolean
}>(), {
  placeholder: 'Selecciona una opción',
  defaultValue: '',
  disabled: false
})

const emit = defineEmits<{
  'update:modelValue': [value: string | number]
}>()

const selectedValue = computed({
  get: () => props.modelValue ?? props.defaultValue,
  set: (value: string | number) => {
    emit('update:modelValue', value)
  }
})
</script>
<template>
  <div>
    <label v-if="label" class="text-sm font-black mb-1 block">
      {{ label }}
      <span v-if="required" class="text-ch ml-1">*</span>
    </label>

    <div class="relative h-full">
      <select
        v-model="selectedValue"
        :required="required"
        :disabled="disabled"
        class="w-full h-full appearance-none rounded-2xl border-2 px-4 py-3 pr-12 text-lg font-bold bg-white outline-none focus:border-mx disabled:opacity-50 disabled:cursor-not-allowed"
        :class="[
          error ? 'border-ch' : 'border-rp',
          selectedValue === '' ? 'text-stone-400' : 'text-black'
        ]"
      >
        <option value="" disabled>
          {{ placeholder }}
        </option>

        <option
          v-for="option in options"
          :key="option.value"
          :value="option.value"
          :disabled="option.disabled"
          class="text-black"
        >
          {{ option.label }}
        </option>
      </select>

      <i class="bi bi-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-mx pointer-events-none"></i>
    </div>

    <p v-if="error" class="text-sm font-bold text-ch mt-1">
      {{ error }}
    </p>
  </div>
</template>