<script setup>
import { computed, useAttrs, useSlots } from 'vue'
import BaseIcon from '@/Components/ui/BaseIcon.vue'

defineOptions({ inheritAttrs: false })

const props = defineProps({
    variant: { type: String, default: 'primary' },
    size: { type: String, default: 'md' }, // 'md' | 'lg'
    icon: String,
    type: { type: String, default: 'button' },
    customIcon: { type: Boolean, default: false },
    iconSize: { type: String, default: 'text-xl' },
    iconWeight: { type: String, default: '' },
    loading: Boolean,
    disabled: Boolean,
    label: { type: String, default: '' },
    sublabel: { type: String, default: '' },
    span: { type: String, default: '' },
    required: { type: Boolean, default: false }
})

const attrs = useAttrs()
const slots = useSlots()

// class y style van al wrapper; el resto (onClick, type, etc.) al <button>
const buttonAttrs = () => {
    const { class: _class, style: _style, ...rest } = attrs
    return rest
}

// El variant solo define colores
const variants = {
    primary: 'bg-mx text-white shadow',
    secondary: 'bg-rp text-mx',
    danger: 'bg-ch text-white',
    none: 'bg-white text-stone-700 border-2 border-rp',
}

// El size define el tamaño
const sizes = {
    md: 'px-4 py-3 min-h-[48px]',
    lg: 'px-5 py-4 text-lg min-h-[56px]',
}

const iconOnly = computed(() =>
    !!props.icon &&
    !props.label &&
    !props.sublabel &&
    !props.span
)

// Hay texto principal (label, span o contenido en el slot)
const hasMainText = computed(() =>
    !!props.label || !!props.span || !!slots.default
)

const buttonClasses = computed(() => [
    'font-black rounded-2xl active:scale-95 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer',
    'items-center justify-center',

    variants[props.variant] ?? variants.primary,

    !iconOnly.value
        ? [sizes[props.size] ?? sizes.md, 'w-full h-full flex flex-col gap-0']
        : 'inline-flex !w-10 !h-10 !min-h-0 !p-0',

    props.sublabel ? '!py-3' : ''
])
</script>

<template>
    <div :class="attrs.class" :style="attrs.style">
        <button
            v-bind="buttonAttrs()"
            :type="type"
            :disabled="disabled || loading"
            :class="buttonClasses"
        >
            <!-- Botón solo con ícono -->
            <template v-if="iconOnly">
                <BaseIcon
                    v-if="customIcon"
                    :name="icon"
                    :size="22"
                    class="block"
                />
                <i
                    v-else
                    :class="[
                        'bi bi-' + icon,
                        iconSize,
                        iconWeight,
                        'inline-flex items-center justify-center leading-none'
                    ]"
                ></i>
            </template>

            <template v-else>
                <!-- Fila principal: ícono + span/label -->
                <div class="relative flex items-center justify-center w-full min-w-0 flex-1">
                    <span
                        v-if="icon"
                        :class="hasMainText
                            ? 'absolute left-0 top-1/2 -translate-y-1/2 w-7 flex items-center justify-center'
                            : 'flex items-center justify-center'"
                    >
                        <BaseIcon
                            v-if="customIcon"
                            :name="icon"
                            :size="22"
                            class="block"
                        />
                        <i
                            v-else
                            :class="[
                                'bi bi-' + icon,
                                iconSize,
                                iconWeight,
                                'inline-flex items-center justify-center leading-none'
                            ]"
                        ></i>
                    </span>

                    <div
                        v-if="hasMainText"
                        :class="[
                            'flex flex-col items-center justify-center min-w-0 w-full',
                            icon ? 'px-7' : ''
                        ]"
                    >
                        <span v-if="span" class="text-sm font-medium">
                            {{ span }}
                        </span>

                        <span v-if="label" class="leading-tight text-center">
                            {{ label }}
                        </span>

                        <slot />
                    </div>
                </div>

                <!-- Fila inferior: sublabel siempre abajo -->
                <span v-if="sublabel" class="text-sm text-center w-full leading-tight">
                    {{ sublabel }}
                </span>
            </template>
        </button>
    </div>
</template>