<script setup>
import { ref, computed } from 'vue'
import { Head, useForm, usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import NuevoPedido from './Components/NuevoPedido.vue'
import BaseIcon from '@/Components/ui/BaseIcon.vue'

const page = usePage()
const products = computed(() => page.props.products)
const sizes = computed(() => page.props.sizes)

const services = [
  { tipo: 'local',  icon: 'shop', label: 'Consumo en establecimiento', color: 'bg-mx' },
  { tipo: 'llevar', icon: 'bag',  label: 'Para llevar',                color: 'bg-ch' },
]

const draft = ref(null)

const start = (tipo) => {
    draft.value = { tipo }
}
const cancel = () => {
  draft.value = null
}
</script>
<template>
    <Head title="Nuevo pedido" />

    <AppLayout>
        <div v-if="!draft" class="max-w-3xl mx-auto text-center pt-6">
            <div class="w-20 h-20 rounded-full bg-mx text-white flex items-center justify-center mx-auto">
                <BaseIcon name="frappes" size="40" />
            </div>
            <h1 class="text-4xl font-black text-mx mt-3">Nuevo pedido</h1>
            <p class="font-bold text-stone-500">
              Elige el tipo de servicio.
            </p>
          
            <div class="grid sm:grid-cols-2 gap-4 mt-6">
                <button
                    v-for="s in services"
                    :key="s.tipo"
                    type="button"
                    class="text-white rounded-[2rem] p-5 sm:p-8 shadow-xl active:scale-95 flex flex-col items-center"
                    :class="s.color"
                    @click="start(s.tipo)"
                >   
                    <i :class="`bi bi-${s.icon} text-5xl sm:text-6xl leading-none`"></i>
                    <div class="text-xl sm:text-2xl font-black mt-2">{{ s.label }}</div>
                </button>
            </div>
        </div>

        <div v-else class="w-full mx-auto">
            <NuevoPedido
                :tipo="draft.tipo"
                :products="products"
                :sizes="sizes"
                @cancel="cancel"
            />
        </div>
    </AppLayout>
</template>