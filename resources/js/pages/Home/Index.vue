<script setup>
import { Head, router, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

import AppLayout from '@/Layouts/AppLayout.vue'
import PageHeader from '@/Components/PageHeader.vue'
import BaseCard from '@/Components/ui/BaseCard.vue'
import BaseButton from '@/Components/ui/BaseButton.vue'
import BaseIcon from '@/Components/ui/BaseIcon.vue'

const page = usePage()

const user = computed(() => page.props.user)
const orderPendiente = computed(() => page.props.orderPendiente)
const ingredientLow = computed(() => page.props.ingredientLow)

const topProducts = computed(() => (page.props.masVendidos ?? []).map(p => ({ name: p.name, qty: Number(p.qty) })))

const maxQty = computed(() => Math.max(...topProducts.value.map(p => p.qty), 1))

const totalPendientes = computed(() => orderPendiente.value.reduce((suma, o) => suma + Number(o.total), 0))

const money = (n) => '$' + n.toFixed(2).replace('.00', '')

const ventasHoy         = computed(() => page.props.ventasHoy ?? 0)
const ventasRegistradas = computed(() => page.props.ventasRegistradas ?? 0)
const ticketPromedio    = computed(() => page.props.ticketPromedio ?? 0)
const pedidosActivos    = computed(() => orderPendiente.value.length)
</script>
<template>
  <Head title="Inicio" />

  <AppLayout>
    <PageHeader :title="`Hola, ${user.name}`" description="Resumen de hoy">
      <BaseButton @click="router.visit('/nuevo')">
        <i class="bi bi-plus-circle"></i> Nuevo pedido
      </BaseButton>
    </PageHeader>

    <!-- tarjetas de color: 2 columnas en móvil, 4 en pantallas grandes -->
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-3">
    
        <div class="rounded-3xl p-5 text-white shadow-lg bg-mx">
            <div class="h-8 flex items-center">
                <i class="bi bi-currency-dollar text-3xl leading-none"></i>
            </div>
            <div class="text-3xl font-black mt-1">{{ money(ventasHoy) }}</div>
            <div class="font-bold opacity-90">Ventas de hoy</div>
        </div>
      
        <div class="rounded-3xl p-5 text-white shadow-lg bg-ch">
            <div class="h-8 flex items-center">
                <BaseIcon name="list" class="w-8 h-8" />
            </div>
            <div class="text-3xl font-black mt-1">{{ ventasRegistradas }}</div>
            <div class="font-bold opacity-90">Ventas registradas</div>
        </div>
      
        <div class="rounded-3xl p-5 text-white shadow-lg bg-pink-400">
            <div class="h-8 flex items-center">
                <i class="bi bi-credit-card text-3xl leading-none"></i>
            </div>
            <div class="text-3xl font-black mt-1">{{ money(ticketPromedio) }}</div>
            <div class="font-bold opacity-90">Ticket promedio</div>
        </div>
      
        <div class="rounded-3xl p-5 text-white shadow-lg bg-amber-400">
            <div class="h-8 flex items-center">
                <i class="bi bi-clock text-3xl leading-none"></i>
            </div>
            <div class="text-3xl font-black mt-1">{{ pedidosActivos }}</div>
            <div class="font-bold opacity-90">Pedidos activos</div>
        </div>
      
    </section>

    <!-- paneles: 1 columna en móvil y tablet, 3 en pantallas grandes -->
    <div class="grid lg:grid-cols-3 gap-3 mt-3">
      <!-- Más vendidos -->
      <BaseCard>
        <b class="text-lg flex items-center gap-2 text-mx">
          <i class="bi bi-fire"></i> Más vendidos (7 días)
        </b>
        <div v-for="p in topProducts" :key="p.name" class="mt-2">
          <div class="flex justify-between text-sm font-bold">
            <span>{{ p.name }}</span>
            <span>{{ p.qty }}</span>
          </div>
          <div class="h-3 rounded-full bg-rp">
            <div
              class="h-3 rounded-full bg-mx"
              :style="{ width: (p.qty / maxQty * 100) + '%' }"
            ></div>
          </div>
        </div>
      </BaseCard>

      <!-- Pedidos por cobrar -->
      <BaseCard>
        <b class="text-lg flex items-center gap-2 text-ch">
          <i class="bi bi-clock"></i> Pedidos por cobrar
        </b>
        <p v-if="orderPendiente.length === 0" class="text-stone-500 mt-2">Sin pedidos activos</p>
        <div v-for="order in orderPendiente" :key="order.turno_number" class="flex justify-between items-center mt-2 gap-2">
          <b>{{ order.turno_number }}</b>
          <span class="text-xs font-black rounded-full px-3 py-1 bg-rp text-mx">
            {{ order.service_type.name }}
          </span>
          <b>{{ money(totalPendientes) }}</b>
        </div>
      </BaseCard>

      <!-- Inventario bajo -->
      <BaseCard>
        <b class="text-lg flex items-center gap-2 text-ch">
          <i class="bi bi-exclamation-triangle"></i> Inventario bajo
        </b>
        <p v-if="ingredientLow.length === 0" class="text-stone-500 mt-2">Todo en orden</p>
        <div v-for="ingredient in ingredientLow" :key="ingredient.name" class="flex justify-between gap-2 mt-2 font-bold">
          <span class="truncate">{{ ingredient.name }}</span>
          <span class="text-ch shrink-0">{{ ingredient.stock }} {{ ingredient.unit.name }}</span>
        </div>
      </BaseCard>
    </div>
  </AppLayout>
</template>