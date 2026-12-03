<script setup>
import { computed, ref } from 'vue'
import { Head, usePage, useForm, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import PageHeader from '@/Components/PageHeader.vue'
import BaseButton from '@/Components/ui/BaseButton.vue';
import BaseCard from '@/Components/ui/BaseCard.vue';
import BaseModal from '@/Components/ui/BaseModal.vue';
import PaymentModal from './Modals/PaymentModal.vue';
import Ticket from './Modals/Ticket.vue';

const page = usePage()

const orders = computed(() => page.props.orders)
const paymentMethod = computed(() => page.props.paymentMethod)
const ordersPendientes = computed(() => orders.value.filter(order => order.status === 'pendiente'))

const ordersCancelados = computed(() => orders.value.filter(order => order.status === 'cancelado'))

const filtroActivo = ref(1)
const mostrarModal = ref(false)
const cancelarModal = ref(false)
const paymentModal = ref(false)
const ticketModal = ref(false)
const ticketData = computed(() => page.props.ticket)
const pedidoSeleccionado = ref(null)
const cancelando = ref(false)

const finalizarCobro = () => {
    cerrarModales()
    ticketModal.value = true
}

const formatHora = (value) => {
    if (!value) return '--'
    const [h, m] = value.split(':').map(Number)
    const sufijo = h >= 12 ? 'p.m.' : 'a.m.'
    const hora12 = h % 12 || 12
    return `${String(hora12).padStart(2, '0')}:${String(m).padStart(2, '0')} ${sufijo}`
}
const totalProductos = (order) => {
    return (order.items ?? []).reduce((suma, item) => suma + Number(item.qty), 0)
}

const abrirDetallePedido = (order) => {
    pedidoSeleccionado.value = order
    mostrarModal.value = true
}
const confirmarCancelacion = () => {
    if (!pedidoSeleccionado.value || cancelando.value) return

    cancelando.value = true

    router.post('/pedidos/cancelar', {
        order_id: pedidoSeleccionado.value.id
    }, {
        preserveScroll: true,
        onSuccess: () => {
            cancelarModal.value = false
            mostrarModal.value = false
            pedidoSeleccionado.value = null
        },
        onFinish: () => {
            cancelando.value = false
        }
    })
}
const cerrarModales = () => {
    paymentModal.value = false
    cancelarModal.value = false
    mostrarModal.value = false
    pedidoSeleccionado.value = null
}
</script>

<template>
    <Head title="Pedidos" />
    <AppLayout>
        <PageHeader title="Pedidos" description="Toca un pedido para ver el detalle, cobrarlo o cancelarlo" />
        
        <div class="grid grid-cols-2 gap-2 max-w-md mb-4">
            <BaseButton
                class="w-full h-13 text-sm md:text-base cursor-pointer"
                :variant="filtroActivo === 1 ? 'primary' : 'none'"
                :label="`Por Cobrar (${ordersPendientes.length})`"
                @click="filtroActivo = 1"
            />

            <BaseButton
                class="w-full h-13 text-sm md:text-base cursor-pointer"
                :variant="filtroActivo === 2 ? 'primary' : 'none'"
                :label="`Cancelados (${ordersCancelados.length})`"
                @click="filtroActivo = 2"
            />
        </div>
        <div v-if="filtroActivo === 1">
            <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 cursor-pointer">
                <BaseCard v-for="order in ordersPendientes" class="hover:shadow-lg" @click="abrirDetallePedido(order)">
                    <div class="flex justify-between items-center gap-2">
                        <b class="text-2xl sm:text-3xl font-black text-mx">{{ order.turno_number }}</b>
                        <span class="text-sm font-bold text-stone-500">{{ formatHora(order.ordered_on) }}</span>
                    </div>
                    <div class="inline-flex max-w-full items-center justify-center gap-1 bg-mg rounded-full px-2 sm:px-3 py-1 text-[11px] sm:text-sm font-black mt-1">
                        <i class="bi bi-shop-window shrink-0"></i>
                        <span class="truncate min-w-0">{{ order.service_type.name }}</span>
                    </div>
                    <div class="flex justify-between items-end mt-2">
                        <span class="text-sm text-stone-500 font-bold">
                            {{ totalProductos(order) }} {{ totalProductos(order) === 1 ? 'producto' : 'productos' }}
                        </span>
                        <b class="text-xl sm:text-2xl">${{ order.total }}</b>
                    </div>
                </BaseCard>
            </div>
        </div>
        <div v-else-if="filtroActivo === 2">
            <div v-if="ordersCancelados.length"
                 class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 cursor-pointer">
        
                <BaseCard v-for="order in ordersCancelados" :key="order.id" class="hover:shadow-lg" @click="abrirDetallePedido(order)">
                    <div class="flex justify-between items-center gap-2">
                        <b class="text-2xl sm:text-3xl font-black text-mx">
                            {{ order.turno_number }}
                        </b>
                        <span class="text-sm font-bold text-stone-500">
                            {{ formatHora(order.ordered_on) }}
                        </span>
                    </div>
                
                    <div class="inline-flex items-center gap-1 bg-mg rounded-full px-3 py-1 text-sm font-black mt-1">
                        <i class="bi bi-shop-window"></i>
                        {{ order.service_type.name }}
                    </div>
                
                    <div class="flex justify-between items-end mt-2">
                        <span class="text-sm text-stone-500 font-bold">
                            {{ totalProductos(order) }}
                            {{ totalProductos(order) === 1 ? 'producto' : 'productos' }}
                        </span>
                        <b class="text-xl sm:text-2xl">${{ order.total }}</b>
                    </div>
                </BaseCard>
            </div>
        
            <BaseCard v-else class="bg-white shadow-sm p-4 text-center py-10 text-stone-500 font-bold">
                <span>No hay pedidos cancelados</span>
            </BaseCard>
        </div>
    </AppLayout>

    <BaseModal :open="mostrarModal" @close="mostrarModal = false" width="max-w-sm sm:max-w-lg lg:max-w-xl">
        <template v-if="pedidoSeleccionado">
            <header>
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h3 class="text-4xl font-black text-mx mb-3">{{ pedidoSeleccionado.turno_number }}</h3>
                        <!-- <div v-if="pedidoSeleccionado.customer" class="text-sm text-stone-500 font-semibold mt-1">
                            {{ pedidoSeleccionado.customer }}
                        </div> -->
                        <div class="font-bold text-stone-500 flex items-center gap-1">
                            <i class="bi bi-shop-window"></i>
                            {{ pedidoSeleccionado.service_type.name }}
                        </div>
                    </div>
            
                    <div>
                        <BaseButton variant="secondary" icon="x-lg" @click="mostrarModal = false"/>
                    </div>
                </div>
            </header>
            <section>
                <div class="mt-3">
                    <div v-for="item in pedidoSeleccionado.items" :key="item.id">
                        <div class="border-t border-rp py-2">
                            <div class="flex justify-between gap-2">
                                <b>{{ item.qty }} × {{ item.product_name }}</b>
                                <b>${{ (Number(item.unit_price) * Number(item.qty)).toFixed(2) }}</b>
                            </div>
                            <div class="text-sm text-stone-500">
                                <span v-if="item.size">
                                    {{ item.size.name }}
                                </span>
                            
                                <span v-if="item.flavor">
                                    · {{ item.flavor }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between text-3xl font-black border-t-2 border-mx pt-3">
                    <span>Total</span>
                    <span class="text-mx">${{ Number(pedidoSeleccionado.total) }}</span>
                </div>
            </section>
            <template v-if="pedidoSeleccionado.status === 'cancelado'">
                <div class="mt-4 rounded-2xl bg-stone-100 text-stone-600 font-bold text-center p-3">
                    Pedido cancelado
                </div>
            </template>

            <footer v-else class="grid grid-cols-2 gap-2 mt-4">
                <BaseButton
                    variant="secondary"
                    icon="trash"
                    label="Cancelar Pedido"
                    @click="cancelarModal = true"
                />
                <BaseButton
                    variant="primary"
                    icon="currency-dollar"
                    label="Cobrar"
                    @click="paymentModal = true"
                />
            </footer>
        </template>
    </BaseModal>

    <BaseModal :open="cancelarModal" z-index="z-[60]" @close="cancelarModal = false">
        <template v-if="pedidoSeleccionado">
            <h3 class="text-lg sm:text-xl font-black">
                ¿Cancelar el pedido {{ pedidoSeleccionado.turno_number }}?
            </h3>

            <div class="grid grid-cols-2 gap-2 mt-4">
                <BaseButton variant="secondary" label="Volver" @click="cancelarModal = false"/>
                <BaseButton variant="primary" label="Confirmar" :disabled="cancelando" :loading="cancelando" @click="confirmarCancelacion"/>
            </div>
        </template>
    </BaseModal>
    <PaymentModal
        :open="paymentModal"
        :order="pedidoSeleccionado"
        :paymentMethod="paymentMethod"
        @close="cerrarModales"
        @paid="finalizarCobro"
    />
    <Ticket :open="ticketModal" :sale="ticketData" @close="ticketModal = false" />
</template>