<script setup>
import { ref, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import TabTostinachos from './TabTostinachos.vue'
import TabFrappes from './TabFrappes.vue'
import TabChamoyadas from './TabChamoyadas.vue'
import TabRefrescos from './TabRefrescos.vue'
import BaseButton from '@/Components/ui/BaseButton.vue'
import BaseQuantitySelector from '@/Components/ui/BaseQuantitySelector.vue'
import BaseModal from '@/Components/ui/BaseModal.vue'
import BaseIcon from '@/Components/ui/BaseIcon.vue'

const props = defineProps({
    tipo: {
        type: String,
        required: true,
        validator: (value) => ['local', 'llevar'].includes(value)
    },
    products: {
        type: Array,
        default: () => []
    },
    sizes: {
        type: Array,
        default: () => []
    },
})
const productosTostinachos = computed(() =>
    props.products.filter(
        product => product.category?.name?.toLowerCase() === 'tostinachos'
    )
)

const productosFrappes = computed(() =>
    props.products.filter(product => product.category_id === 4)
)

const productosChamoyadas = computed(() =>
    props.products.filter(product => product.category_id === 1)
)

const productosRefrescos = computed(() =>
    props.products.filter(product => product.category_id === 3)
)

const emit = defineEmits(['cancel'])

const activeTab = ref('tostinachos')

const tabs = [
    { id: 'tostinachos', label: 'Tostinachos', icon: 'tostinachos' },
    { id: 'frappes', label: 'Frappes', icon: 'frappes' },
    { id: 'chamoyadas', label: 'Chamoyadas', icon: 'chamoyadas' },
    { id: 'refrescos', label: 'Refrescos', icon: 'refrescos' }
]
const cantidad = ref(1)
const mostrarModal = ref(false)

const carrito = ref([])

let siguienteIdCarrito = 1

const agregarAlCarrito = (producto) => {
    carrito.value.push({
        ...producto,
        cart_id: siguienteIdCarrito++
    })
}

const totalCarrito = computed(() =>
    carrito.value.reduce((total, item) => {
        const totalExtras = item.extras.reduce(
            (suma, extra) => suma + Number(extra.price),
            0
        )
        return total + (Number(item.unit_price) + totalExtras) * item.qty
    }, 0)
)

const eliminarDelCarrito = (cartId) => {
    carrito.value = carrito.value.filter(
        item => item.cart_id !== cartId
    )
}
const actualizarCantidad = (cartId, cantidad) => {
    const item = carrito.value.find(
        producto => producto.cart_id === cartId
    )

    if (item) {
        item.qty = cantidad
    }
}
const enviarPedido = () => {
    if (carrito.value.length === 0) {
        return
    }

    const pedido = {
        tipo: props.tipo,

        total: totalCarrito.value,

        items: carrito.value.map(item => ({
            product_id: item.product_id,
            product_name: item.product_name,
            size_id: item.size_id,
            flavor: item.flavor,
            qty: item.qty,
            unit_price: item.unit_price,

            extras: (item.extras ?? []).map(extra => ({
                extra_id: extra.extra_id,
                name: extra.name,
                price: extra.price
            }))
        }))
    }

    router.post('/nuevo/order', pedido, {
        preserveScroll: true,

        onSuccess: () => {
            carrito.value = []
        },
    })
}
</script>

<template>
    <header class="flex flex-wrap gap-2 items-center">
        <span class="bg-mg font-black rounded-2xl px-3 sm:px-4 py-2 flex items-center gap-2 text-sm sm:text-base">
            <i :class="`bi bi-${tipo === 'local' ? 'shop' : 'bag'}`"></i>
            {{ tipo === 'local' ? 'En establecimiento' : 'Para llevar' }}
        </span>
    </header>

    <div class="flex flex-col md:flex-row gap-4 max-h-[90vh] overflow-y-auto hide-scrollbar min-w-0">
        <section class="mt-4 w-full min-w-0 md:flex-1 md:min-h-0">
            <!-- Pestañas -->
            <div class="grid grid-cols-4 gap-1.5 sm:gap-2">
                <button
                    v-for="tab in tabs"
                    :key="tab.id"
                    type="button"
                    class="min-w-0 rounded-xl sm:rounded-2xl px-1 sm:px-3 py-2 sm:py-3 flex flex-col items-center justify-center gap-1 sm:gap-2 font-black text-[9px] sm:text-sm transition-all"
                    :class="activeTab === tab.id
                        ? 'bg-mx text-white shadow-md'
                        : 'bg-white text-stone-700 border border-rp'"
                    @click="activeTab = tab.id"
                >
                    <BaseIcon :name="tab.icon" class="w-6 h-6"/>
                    <span class="truncate max-w-full">{{ tab.label }}</span>
                </button>
            </div>

            <!-- Productos de la categoría seleccionada -->
            <div class="mt-4 min-w-0">
                <TabTostinachos v-if="activeTab === 'tostinachos'" :products="productosTostinachos" @add-to-cart="agregarAlCarrito" :sizes="sizes"/>
                <TabFrappes v-else-if="activeTab === 'frappes'" :products="productosFrappes" @add-to-cart="agregarAlCarrito" :sizes="sizes"/>
                <TabChamoyadas v-else-if="activeTab === 'chamoyadas'" :products="productosChamoyadas" @add-to-cart="agregarAlCarrito" :sizes="sizes"/>
                <TabRefrescos v-else-if="activeTab === 'refrescos'" :products="productosRefrescos" @add-to-cart="agregarAlCarrito" :sizes="sizes"/>
            </div>
        </section>

        <section class="w-full min-w-0 md:w-80 lg:w-96 md:shrink-0">
            <div class="bg-white rounded-3xl shadow-sm border border-rp p-3 sm:p-4 w-full flex flex-col max-h-[90vh] md:h-[90vh]">
            
                <div class="text-lg sm:text-xl font-black flex items-center gap-2 shrink-0">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 shrink-0"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1ZM16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8M12 17.5v-11"></path></svg>
                    Pedido
                </div>
            
                <div class="flex-1 overflow-y-auto mt-2 min-h-[120px] hide-scrollbar">
                
                    <div
                        v-if="!carrito.length"
                        class="h-full flex items-center justify-center text-center text-stone-400"
                    >
                        <div>
                            <BaseIcon name="shopping-cart" class="w-10 h-10 mx-auto mb-2"/>
                            <p class="font-bold">Tu carrito está vacío</p>
                            <p class="text-sm">Agrega productos para comenzar</p>
                        </div>
                    </div>
                
                    <div
                        v-for="item in carrito"
                        :key="item.cart_id"
                        class="border-b border-rp py-2"
                    >
                        <div class="flex justify-between gap-2">
                            <b>{{ item.product_name }}</b>
                            <b>${{ ((item.unit_price + item.extras.reduce((sum, extra) => sum + Number(extra.price), 0)) * item.qty).toFixed(2) }}</b>
                        </div>
                    
                        <div class="text-sm text-stone-500">
                            <span v-if="item.size_id">
                                {{ sizes.find(size => size.id === item.size_id)?.name }}
                            </span>

                            <span v-if="item.flavor">{{ item.flavor }}</span>
                        
                            <span
                                v-for="extra in item.extras"
                                :key="extra.extra_id"
                            >
                                · {{ extra.name }}
                            </span>
                        </div>
                    
                        <div class="flex flex-wrap items-center justify-between gap-2 mt-1">
                            <BaseQuantitySelector
                                :model-value="item.qty"
                                @update:model-value="actualizarCantidad(item.cart_id, $event)"
                            />
                        
                            <BaseButton
                                icon="trash"
                                variant="secondary"
                                @click="eliminarDelCarrito(item.cart_id)"
                            />
                        </div>
                    </div>
                </div>
            
                <footer class="shrink-0">
                    <div class="flex justify-between text-2xl sm:text-3xl font-black mt-3">
                        <span>Total</span>
                        <span class="text-mx">${{ totalCarrito.toFixed(2) }}</span>
                    </div>
                
                    <div class="mt-3 grid gap-3">
                        <BaseButton
                            label="Enviar a preparación"
                            @click="enviarPedido"
                            :disabled="!carrito.length"
                        />
                    
                        <BaseButton
                            label="Cancelar pedido"
                            variant="secondary"
                            @click="mostrarModal = true"
                        />
                    </div>
                </footer>
            </div>
        </section>
    </div>
    <BaseModal :open="mostrarModal" @close="mostrarModal = false">
        <div class="text-xl font-black">¿Cancelar este pedido?</div>
        <div class="grid grid-cols-2 gap-2 mt-4">
            <BaseButton label="Volver" variant="secondary" @click="mostrarModal = false"/>
            <BaseButton label="Confirmar" variant="primary"/>
        </div>
    </BaseModal>
</template>