<script setup>
import { computed } from 'vue'
import { Head, usePage, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import PageHeader from '@/Components/PageHeader.vue'
import BaseButton from '@/Components/ui/BaseButton.vue'
import BaseCard from '@/Components/ui/BaseCard.vue'

const page = usePage()

const periodo        = computed(() => page.props.periodo)
const serie          = computed(() => page.props.serie ?? [])
const totalVenta     = computed(() => page.props.totalVenta)
const transacciones  = computed(() => page.props.transacciones)
const ticketPromedio = computed(() => page.props.ticketPromedio)
const porCategoria   = computed(() => page.props.porCategoria)
const porMetodoPago  = computed(() => page.props.porMetodoPago)

const money = (n) =>
    new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(Number(n ?? 0))

// Para las etiquetas de las barras, sin centavos
const moneyShort = (n) =>
    new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN', maximumFractionDigits: 0 }).format(Number(n ?? 0))

// La barra más alta ocupa el 75 % del alto; mínimo 2 % para que siempre se vea
const maxValor = computed(() => Math.max(1, ...serie.value.map((b) => b.total)))
const altura   = (v) => Math.max(2, (v / maxValor.value) * 75)

const cambiarPeriodo = (p) => {
    router.get(window.location.pathname, { periodo: p }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    })
}
</script>

<template>
    <Head title="Reportes" />

    <AppLayout>
        <PageHeader
            title="Reportes de ventas"
            description="Calculados con las ventas registradas"
        />

        <section>
            <div class="flex gap-2 mb-3 h-13">
                <BaseButton label="Diario"  :variant="periodo === 'd' ? undefined : 'none'" @click="cambiarPeriodo('d')" />
                <BaseButton label="Semanal" :variant="periodo === 's' ? undefined : 'none'" @click="cambiarPeriodo('s')" />
                <BaseButton label="Mensual" :variant="periodo === 'm' ? undefined : 'none'" @click="cambiarPeriodo('m')" />
            </div>

            <div class="grid grid-cols-3 gap-3 mb-3">
                <div class="rounded-3xl bg-mx text-white p-4">
                    <div class="text-2xl font-black">{{ money(totalVenta) }}</div>
                    Ventas
                </div>
                <div class="rounded-3xl bg-ch text-white p-4">
                    <div class="text-2xl font-black">{{ transacciones }}</div>
                    Transacciones
                </div>
                <div class="rounded-3xl bg-mg p-4">
                    <div class="text-2xl font-black">{{ money(ticketPromedio) }}</div>
                    Ticket prom.
                </div>
            </div>
        </section>

        <!-- Gráfica de barras -->
        <section class="mb-3 h-64">
            <BaseCard class="h-full">
                <div class="flex items-end gap-2 h-full">
                    <div
                        v-for="b in serie"
                        :key="b.label"
                        class="flex-1 min-w-0 flex flex-col items-center justify-end h-full"
                    >
                        <div class="text-[10px] sm:text-xs font-black">{{ moneyShort(b.total) }}</div>
                        <div
                            class="w-full rounded-t-2xl bg-gradient-to-t from-mx to-pink-300"
                            :style="{ height: altura(b.total) + '%' }"
                        ></div>
                        <div class="text-xs font-bold mt-1 text-center capitalize">{{ b.label }}</div>
                    </div>
                </div>
            </BaseCard>
        </section>

        <section class="grid md:grid-cols-2 gap-3 mt-3">
            <BaseCard>
                <header>
                    <b>Por categoría</b>
                </header>
                <div>
                    <div
                        v-for="c in porCategoria"
                        :key="c.name"
                        class="flex justify-between mt-1 capitalize"
                    >
                        <span>{{ c.name }}</span>
                        <b>{{ money(c.total) }}</b>
                    </div>
                    <p v-if="!porCategoria?.length" class="mt-1 text-sm">Sin ventas registradas.</p>
                </div>
            </BaseCard>

            <BaseCard>
                <header>
                    <b>Por método de pago</b>
                </header>
                <div>
                    <div
                        v-for="m in porMetodoPago"
                        :key="m.name"
                        class="flex justify-between mt-1 capitalize"
                    >
                        <span>{{ m.name }}</span>
                        <b>{{ money(m.total) }}</b>
                    </div>
                    <p v-if="!porMetodoPago?.length" class="mt-1 text-sm">Sin ventas registradas.</p>
                </div>
            </BaseCard>
        </section>
    </AppLayout>
</template>