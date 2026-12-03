<script setup>
import { computed, onMounted } from 'vue'

import BaseModal from '@/Components/ui/BaseModal.vue'
import BaseButton from '@/Components/ui/BaseButton.vue'
import PrintLayout from '@/Components/ui/PrintLayout.vue'
import { usePrinter } from '@/composables/usePrinter'

const props = defineProps({
    open: {
        type: Boolean,
        required: true
    },
    sale: {
        type: Object,
        default: null
    }
})

const emit = defineEmits(['close'])

const {
    estadoImpresora,
    conectada,
    conectando,
    imprimiendo,
    conectar,
    inicializarImpresora,
    imprimirTicket: enviarTicket
} = usePrinter()

// Intenta recuperar la impresora ya autorizada al abrir el componente
onMounted(() => {
    if (!conectada.value) inicializarImpresora()
})

const cambio = computed(() => {
    return Math.max(
        0,
        Number(props.sale?.received || 0) - Number(props.sale?.total || 0)
    )
})

const formatFecha = (value) => {
    if (!value) return ''

    return new Date(value).toLocaleString('es-MX', {
        day: '2-digit',
        month: 'short',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true,
    })
}

const conectarImpresora = async () => {
    try {
        await conectar(true)
    } catch (error) {
        // El usuario cerró el selector: no es un error real
        if (error?.name === 'NotFoundError') return

        alert('No se pudo conectar con la impresora. Verifica que esté encendida.')
    }
}

const imprimir = async () => {
    try {
        if (!props.sale) return

        await enviarTicket(props.sale)
    } catch (error) {
        alert('No se pudo imprimir el ticket. Verifica la conexión.')
    }
}
</script>

<template>
    <BaseModal :open="open" @close="emit('close')" width="max-w-sm">
        <template v-if="sale">
            <PrintLayout>
                <section>
                    <div
                        id="ticket"
                        class="font-mono text-sm text-stone-900 bg-white p-2"
                    >
                        <div class="text-center">
                            <div class="text-2xl font-black">
                                PINK CHAMOY
                            </div>

                            <div>
                                Frappes · Chamoyadas · Tostinachos
                            </div>

                            <div>{{ formatFecha(sale.paid_at) }}</div>
                        </div>

                        <div class="border-y border-dashed border-stone-400 my-2 py-1 flex justify-between gap-2">
                            <b>Turno {{ sale.order.turno_number }}</b>
                            <span>{{ sale.order.service_type.name }}</span>
                        </div>

                        <div
                            v-for="item in sale.order.items"
                            :key="item.id"
                            class="mb-1"
                        >
                            <div class="flex justify-between gap-2">
                                <span>
                                    {{ item.qty }} × {{ item.product_name }}
                                </span>

                                <span class="shrink-0">
                                    ${{ (
                                        Number(item.unit_price) *
                                        Number(item.qty)
                                    ).toFixed(2) }}
                                </span>
                            </div>

                            <div class="text-xs text-stone-500 pl-3">
                                <span v-if="item.size">
                                    {{ item.size.name }}
                                </span>

                                <span v-if="item.flavor">
                                    · {{ item.flavor }}
                                </span>
                            </div>
                        </div>

                        <div class="border-t border-dashed border-stone-400 mt-2 pt-1 flex justify-between text-lg font-black">
                            <span>TOTAL</span>
                            <span>
                                ${{ Number(sale.total).toFixed(2) }}
                            </span>
                        </div>

                        <div class="flex justify-between capitalize gap-2">
                            <span>Pago: {{ sale.payment_method.name }}</span>
                            <span>${{ Number(sale.total).toFixed(2) }}</span>
                        </div>

                        <div class="flex justify-between">
                            <span>Recibido</span>
                            <span>
                                ${{ Number(sale.received).toFixed(2) }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span>Cambio</span>
                            <span>${{ cambio.toFixed(2) }}</span>
                        </div>

                        <div class="text-center mt-3">
                            Atendió: {{ sale.user.name }}
                            <br>
                            Gracias por tu visita
                        </div>
                    </div>
                </section>
            </PrintLayout>

            <footer class="print-hidden">
                <div class="text-center text-xs text-stone-500 mb-2">
                    Impresora: {{ estadoImpresora }}
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <BaseButton
                        variant="secondary"
                        label="Cerrar"
                        @click="emit('close')"
                    />

                    <BaseButton
                        v-if="!conectada"
                        icon="printer"
                        label="Autorizar impresora"
                        :loading="conectando"
                        :disabled="conectando"
                        @click="conectarImpresora"
                    />

                    <BaseButton
                        v-else
                        icon="printer"
                        label="Imprimir"
                        :loading="imprimiendo"
                        :disabled="imprimiendo"
                        @click="imprimir"
                    />
                </div>
            </footer>
        </template>
    </BaseModal>
</template>