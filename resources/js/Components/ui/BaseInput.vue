
<script setup lang="ts">
import { computed, ref } from 'vue'

defineOptions({
    inheritAttrs: false
})

const props = withDefaults(defineProps<{
    modelValue?: string | number
    label?: string
    type?: string
    icon?: string
    iconSize?: string
    iconWeight?: string
    placeholder?: string
    autocomplete?: string
    error?: string

    // Estados
    required?: boolean
    readonly?: boolean
    disabled?: boolean

    // Validaciones
    min?: string | number
    max?: string | number
    minlength?: string | number
    maxlength?: string | number
    step?: string | number
}>(), {
    modelValue: '',
    type: 'text',
    required: false,
    readonly: false,
    disabled: false,
})

const emit = defineEmits<{
    'update:modelValue': [value: string]
}>()

const show = ref(false)

const isPassword = computed(() => props.type === 'password')

const inputType = computed(() =>
    isPassword.value && show.value ? 'text' : props.type
)
</script>

<template>
    <div>
        <!-- Label -->
        <label
            v-if="label"
            class="text-sm font-black mb-1 block"
        >
            {{ label }}
            <span v-if="required" class="text-ch ml-1">*</span>
        </label>

        <div class="relative h-full">
            <!-- Icono -->
            <span
                v-if="icon"
                class="absolute left-4 top-1/2 -translate-y-1/2 text-mx flex items-center pointer-events-none"
            >
                <i
                    :class="[
                        'bi bi-' + icon,
                        iconSize ?? 'text-xl',
                        iconWeight ?? ''
                    ]"
                ></i>
            </span>

            <!-- Input -->
            <input
                v-bind="$attrs"
                :value="modelValue"
                @input="emit('update:modelValue', ($event.target as HTMLInputElement).value)"
                :type="inputType"
                :placeholder="placeholder"
                :autocomplete="autocomplete"
                :required="required"
                :readonly="readonly"
                :disabled="disabled"
                :min="min"
                :max="max"
                :minlength="minlength"
                :maxlength="maxlength"
                :step="step"
                autocapitalize="none"
                class="w-full h-full rounded-2xl border-2 px-4 py-3 text-lg font-bold bg-white outline-none focus:border-mx transition-colors"
                :class="[
                    error ? 'border-ch' : 'border-rp',
                    icon ? 'pl-14' : '',
                    isPassword ? 'pr-14' : '',
                    readonly ? 'bg-stone-100 cursor-default' : '',
                    disabled ? 'opacity-50 cursor-not-allowed' : ''
                ]"
            />

            <!-- Mostrar / ocultar contraseña -->
            <button
                v-if="isPassword"
                type="button"
                :disabled="disabled"
                class="absolute right-2 top-1/2 -translate-y-1/2 p-3 text-stone-500 active:scale-95 flex items-center disabled:cursor-not-allowed"
                @click="show = !show"
            >
                <i
                    :class="`bi bi-${show ? 'eye-slash' : 'eye'} text-xl`"
                ></i>
            </button>
        </div>

        <!-- Error -->
        <p
            v-if="error"
            class="text-sm font-bold text-ch mt-1"
        >
            {{ error }}
        </p>
    </div>
</template>