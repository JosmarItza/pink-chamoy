<script setup>
import { computed, ref } from 'vue'
import { Head, usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import PageHeader from '@/Components/PageHeader.vue'
import BaseButton from '@/Components/ui/BaseButton.vue'
import BaseSearchInput from '@/Components/ui/BaseSearchInput.vue'
import BaseCard from '@/Components/ui/BaseCard.vue'
import Ticket from '../Pedidos/Modals/Ticket.vue'

const page = usePage()
const sales = computed(() => page.props.sales)
const ventaSeleccionada = ref(null)
const filtroActivo = ref('todo')
const busqueda = ref('')

const totalProductos = (sale) => {
    return (sale.order.items ?? []).reduce((total, item) => total + Number(item.qty), 0)
}

const formatFecha = (fecha) => {
    if (!fecha) return ''

    return new Date(fecha.replace(' ', 'T')).toLocaleString('es-MX', {
        day: '2-digit',
        month: 'short',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true,
    })
}

const mostrarTicket = (sale) => {
    ventaSeleccionada.value = sale
}
const ventasFiltradas = computed(() => {
    const ahora = new Date()
    const inicioHoy = new Date(ahora)
    inicioHoy.setHours(0, 0, 0, 0)

    if (filtroActivo.value === 'todo') {
        return sales.value
    }

    if (filtroActivo.value === 'hoy') {
        return sales.value.filter(sale => {
            const fecha = new Date(sale.paid_at.replace(' ', 'T'))
            return fecha >= inicioHoy && fecha <= ahora
        })
    }

    if (filtroActivo.value === '7dias') {
        const inicio = new Date(inicioHoy)
        inicio.setDate(inicio.getDate() - 6)

        return sales.value.filter(sale => {
            const fecha = new Date(sale.paid_at.replace(' ', 'T'))
            return fecha >= inicio && fecha <= ahora
        })
    }

    return sales.value
})
const ventasBuscadas = computed(() => {
    const termino = busqueda.value.trim().toLowerCase()

    if (!termino) return ventasFiltradas.value

    return ventasFiltradas.value.filter(sale => {
        const turno = sale.order.turno_number?.toLowerCase() || ''
        const usuario = sale.user.name?.toLowerCase() || ''

        return turno.includes(termino) || usuario.includes(termino)
    })
})
</script>
<template>
    <Head title="Ventas" />
    <AppLayout>
        <PageHeader title="Historial de ventas" description="0 ventas · $0" />
        <section class="flex gap-2 flex-wrap mb-4">
            <BaseButton label="Todo" :variant="filtroActivo === 'todo' ? 'primary' : 'none'" @click="filtroActivo = 'todo'" class="[&_button]:!px-4"/>
            <BaseButton label="Hoy" :variant="filtroActivo === 'hoy' ? 'primary' : 'none'" @click="filtroActivo = 'hoy'" class="[&_button]:!px-4"/>
            <BaseButton label="7 Días" :variant="filtroActivo === '7dias' ? 'primary' : 'none'" @click="filtroActivo = '7dias'" class="[&_button]:!px-4"/>
            <div class="relative flex-1 min-w-[10rem]">
                <BaseSearchInput v-model="busqueda" placeholder="Buscar turno o empleado" icon="search"/>
            </div>
        </section>
        <section class="grid gap-2">
            <p v-if="ventasBuscadas.length === 0" class="text-stone-500 font-bold">
                {{ busqueda.trim() ? 'No se encontraron ventas.' : 'No hay ventas en este periodo.' }}
            </p>

            <BaseCard v-for="sale in ventasBuscadas" :key="sale.id" class="p-4 flex items-center justify-between gap-3 text-left active:scale-98 cursor-pointer" @click="mostrarTicket(sale)">
                <div class="min-w-0">
                    <div class="flex gap-2 items-center">
                        <b class="text-mx text-lg">{{sale.order.turno_number}}</b> 
                        <span class="text-sm text-stone-500">{{ formatFecha(sale.paid_at) }} · {{ sale.user.name }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-stone-600 mt-1 min-w-0">
                        <span class="shrink-0 font-bold">
                            {{ totalProductos(sale) }} productos:
                        </span>
                    
                        <span class="truncate">
                            {{ sale.order.items.map(item => `${item.qty}× ${item.product_name}`).join(', ') }}
                        </span>
                    </div>
                </div>
                <div class="text-right shrink-0">
                    <b class="text-xl">${{sale.total}}</b>
                    <div class="text-xs font-black capitalize bg-rp text-mx rounded-full px-2">
                        {{ sale.payment_method.name }}
                    </div>
                </div>
            </BaseCard>
        </section>
    </AppLayout>
    
    <Ticket
        :open="!!ventaSeleccionada"
        :sale="ventaSeleccionada"
        @close="ventaSeleccionada = null"
    />
</template>