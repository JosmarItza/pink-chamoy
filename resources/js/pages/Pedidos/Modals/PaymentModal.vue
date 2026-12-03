<script setup>
import { computed, ref, watch } from 'vue'
import { router } from '@inertiajs/vue3'

import BaseModal from '@/Components/ui/BaseModal.vue';
import BaseButton from '@/Components/ui/BaseButton.vue';
import BaseInput from '@/Components/ui/BaseInput.vue';

const props = defineProps({
    open: {
        type: Boolean,
        default: false
    },
    order: {
        type: Object,
        default: null
    },
    paymentMethod: {
        type: Array,
        default: () => [],
    },
})
const emit = defineEmits(['close', 'paid'])
const efectivoRecibido = ref('')

const diferencia = computed(() => {
    const recibido = Number(efectivoRecibido.value || 0)
    const total = Number(props.order?.total || 0)

    return recibido - total
})

const cambio = computed(() => {
    return Math.abs(diferencia.value).toFixed(2)
})
const seleccionarEfectivo = (cantidad) => {
    efectivoRecibido.value = cantidad.toString()
}
const metodoPago = ref('efectivo')

const iconosMetodo = {
    efectivo: 'currency-dollar',
    tarjeta: 'wallet',
    transferencia: 'phone',
}

const metodos = computed(() => {
    return props.paymentMethod.map(m => ({
        id: m.id,
        slug: m.slug,
        label: m.name,
        icon: iconosMetodo[m.slug] || 'wallet',
    }))
})
watch(metodoPago, (metodo) => {
    if (metodo !== 'efectivo') {
        efectivoRecibido.value = Number(props.order?.total || 0).toString()
    } else {
        efectivoRecibido.value = ''
    }
})
const puedeRegistrarPago = computed(() => {
    return Number(efectivoRecibido.value) > 0
})
const metodoSeleccionado = computed(() => {
    return metodos.value.find(m => m.slug === metodoPago.value)
})
const registrarPago = () => {
    if (!puedeRegistrarPago.value || !props.order || !metodoSeleccionado.value) return

    router.post('/pedidos/cobrar', {
        order_id: props.order.id,
        payment_method_id: metodoSeleccionado.value.id,
        total: Number(props.order.total),
        received: Number(efectivoRecibido.value),
    }, {
        preserveScroll: true,
        onSuccess: () => {
            efectivoRecibido.value = ''
            metodoPago.value = 'efectivo'
            emit('paid')
        },
    })
}
</script>
<template>
    <BaseModal :open="open" @close="emit('close')">
        <template v-if="order">
            <header>
                <div class="relative">
                    <div class="text-center">
                        <div class="text-sm font-bold text-stone-500">{{ order.turno_number }}</div>
                        <div class="text-4xl sm:text-5xl font-black text-mx">${{ Number(order.total).toFixed(2) }}</div>
                    </div>
                    <BaseButton class="absolute top-0 right-0" icon="x-lg" variant="secondary" @click="emit('close')"/>
                </div>
            </header>
            <section>
                <div class="grid grid-cols-3 gap-1.5 sm:gap-2 mt-4 h-16 sm:h-20">
                    <BaseButton
                        v-for="m in metodos"
                        :key="m.id"
                        class="[&_button]:!px-1 [&_span]:!text-[11px] sm:[&_span]:!text-sm"
                        :icon="m.icon"
                        icon-size="text-xl sm:text-2xl"
                        icon-weight="font-black"
                        :sublabel="m.label"
                        :variant="metodoPago === m.slug ? 'primary' : 'none'"
                        @click="metodoPago = m.slug"
                    />
                </div>
            
                <div class="mt-4">
                    <BaseInput v-model="efectivoRecibido" label="Efectivo recibido" required/>
                </div>
            
                <template v-if="metodoPago === 'efectivo'">
                    <div class="grid grid-cols-5 gap-1.5 sm:gap-2 mt-2">
                        <BaseButton @click="seleccionarEfectivo(Number(props.order?.total || 0))" class="[&_button]:!px-1 [&_button]:!min-h-[40px] [&_span]:!text-xs sm:[&_span]:!text-base" variant="secondary" label="Exacto"/>
                        <BaseButton @click="seleccionarEfectivo(50)" class="[&_button]:!px-1 [&_button]:!min-h-[40px] [&_span]:!text-xs sm:[&_span]:!text-base" variant="secondary" label="$50"/>
                        <BaseButton @click="seleccionarEfectivo(100)" class="[&_button]:!px-1 [&_button]:!min-h-[40px] [&_span]:!text-xs sm:[&_span]:!text-base" variant="secondary" label="$100"/>
                        <BaseButton @click="seleccionarEfectivo(200)" class="[&_button]:!px-1 [&_button]:!min-h-[40px] [&_span]:!text-xs sm:[&_span]:!text-base" variant="secondary" label="$200"/>
                        <BaseButton @click="seleccionarEfectivo(500)" class="[&_button]:!px-1 [&_button]:!min-h-[40px] [&_span]:!text-xs sm:[&_span]:!text-base" variant="secondary" label="$500"/>
                    </div>
                
                    <div class="text-2xl font-black mt-3 text-center">
                        Cambio:
                        <span class="text-ch">
                            ${{ cambio }}
                        </span>
                    </div>
                </template>
            </section>
            <footer class="mt-5">
                <BaseButton label="Registrar Pago" variant="primary" :disabled="!puedeRegistrarPago" @click="registrarPago"/>
            </footer>
        </template>
    </BaseModal>
</template>