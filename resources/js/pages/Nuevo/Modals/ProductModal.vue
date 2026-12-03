<script setup>
import { ref, computed, watch } from 'vue';

import BaseButton from '@/Components/ui/BaseButton.vue';
import BaseModal from '@/Components/ui/BaseModal.vue';
import CategoryTile from '@/Components/ui/CategoryTile.vue';
import BaseQuantitySelector from '@/Components/ui/BaseQuantitySelector.vue';

const props = defineProps({
    open: {
        type: Boolean,
        required: true
    },
    product: {
        type: Object,
        default: null
    },
    sizes: {
        type: Array,
        default: () => []
    },
})

const emit = defineEmits(['close', 'add-to-cart'])

const tamanos = computed(() => props.sizes)

const cantidad = ref(1)
const saborSeleccionado = ref(null)
const extrasSeleccionados = ref([])
const tamanoSeleccionado = ref(null)

const tieneTamanos = computed(() =>
    Number(props.product?.has_sizes) === 1
)

const extras = computed(() =>
    props.product?.category?.extras ?? []
)

const sabores = computed(() =>
    props.product?.flavors ?? []
)
const requiereSabor = computed(() => sabores.value.length > 0)

const faltaSeleccionarSabor = computed(() =>
    requiereSabor.value && !saborSeleccionado.value
)
const precioExtras = computed(() =>
    extrasSeleccionados.value.reduce(
        (total, extra) => total + Number(extra.price),
        0
    )
)

const precioTamano = computed(() =>
    Number(tamanoSeleccionado.value?.price_delta ?? 0)
)

const total = computed(() =>
    (
        Number(props.product?.price ?? 0) +
        precioTamano.value +
        precioExtras.value
    ) * cantidad.value
)

const seleccionarSabor = (sabor) => {
    saborSeleccionado.value = sabor
}

const seleccionarExtra = (extra) => {
    const index = extrasSeleccionados.value.findIndex(
        seleccionado => seleccionado.id === extra.id
    )

    if (index === -1) {
        extrasSeleccionados.value.push(extra)
    } else {
        extrasSeleccionados.value.splice(index, 1)
    }
}

const seleccionarTamano = (size) => {
    tamanoSeleccionado.value = size
}
const ingredientesBajos = computed(() =>
    (props.product?.ingredients ?? []).filter(
        ingrediente => Number(ingrediente.stock) <= Number(ingrediente.min_stock)
    )
)

const productoNoDisponible = computed(() =>
    ingredientesBajos.value.length > 0
)
const agregarAlPedido = () => {
    if (productoNoDisponible.value) {
        return
    }

    if (tieneTamanos.value && !tamanoSeleccionado.value) {
        return
    }

    if (faltaSeleccionarSabor.value) {
        return
    }

    emit('add-to-cart', {
        product_id: props.product.id,
        product_name: props.product.name,
        size_id: tamanoSeleccionado.value?.id ?? null,
        flavor: saborSeleccionado.value?.name ?? null,
        qty: cantidad.value,
        unit_price: Number(props.product.price) + precioTamano.value,
        extras: extrasSeleccionados.value.map(extra => ({
            extra_id: extra.id,
            name: extra.name,
            price: Number(extra.price)
        }))
    })

    emit('close')
}
watch(() => props.open, isOpen => {
    if (isOpen) {
        cantidad.value = 1
        saborSeleccionado.value = null
        extrasSeleccionados.value = []

        tamanoSeleccionado.value = tieneTamanos.value
            ? tamanos.value.find(
                size => Number(size.price_delta) === 0
            ) ?? null
            : null
    }
})
</script>
<template>
    <BaseModal :open="open" width="max-w-xl">
        <template v-if="product">
            <header>
                <div class="flex gap-3 items-center">
                    <div class="shrink-0">
                        <CategoryTile
                            :category="product.category.lowercasname"
                            display="icon"
                            class="!w-24 !h-25  "
                        />
                    </div>
                    <div class="min-w-0">
                        <div class="text-xl sm:text-2xl font-black">{{ product.name }}</div>
                        <div class="text-mx font-black">Base ${{ product.price }}</div>
                    </div>
                </div>
            </header>

            <section>
                <div
                    v-if="productoNoDisponible"
                    class="mt-4 p-3 rounded-xl bg-red-50 border border-red-200"
                >
                    <div class="font-black text-red-600">
                        <i class="bi bi-exclamation-triangle-fill mr-1"></i>
                        Producto no disponible
                    </div>
                
                    <p class="text-sm text-red-600 mt-1">
                        No puedes agregar este producto porque tiene ingredientes con existencias bajas:
                    </p>
                
                    <ul class="mt-2 text-sm text-red-700">
                        <li v-for="ingrediente in ingredientesBajos" :key="ingrediente.id">
                        </li>
                    </ul>
                </div>
                <div v-if="tieneTamanos">
                    <div class="mt-4 font-black">Tamaño</div>
                    <div class="grid grid-cols-3 gap-2">
                        <BaseButton
                            v-for="size in tamanos"
                            :key="size.id"
                            :label="size.name"
                            :sublabel="Number(size.price_delta) === 0 ? 'incluido' : `+${size.price_delta}`"
                            :variant="tamanoSeleccionado?.id === size.id ? 'primary' : 'none'"
                            class="!h-20"
                            @click="seleccionarTamano(size)"
                        />
                    </div>
                </div>
                <div v-if="sabores.length">
                    <div class="mt-4 font-black">Sabor</div>
                
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        <BaseButton
                            v-for="sabor in sabores"
                            :key="sabor.id"
                            :label="sabor.name"
                            :variant="saborSeleccionado?.id === sabor.id ? 'primary' : 'none'"
                            class="!h-12"
                            @click="seleccionarSabor(sabor)"
                        />
                    </div>
                
                    <p v-if="faltaSeleccionarSabor" class="mt-2 text-sm text-red-500 font-semibold">
                        Debes seleccionar un sabor para continuar.
                    </p>
                </div>
                <div v-if="extras.length">
                    <div class="mt-4 font-black">Extras</div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        <BaseButton
                            v-for="extra in extras"
                            :key="extra.id"
                            :label="`${extra.name} +${extra.price}`"
                            :variant="extrasSeleccionados.some(item => item.id === extra.id) ? 'primary' : 'none'"
                            class="!h-12"
                            @click="seleccionarExtra(extra)"
                        />
                    </div>
                </div>

                <div class="flex items-center justify-between gap-3 mt-5">
                    <BaseQuantitySelector v-model="cantidad" />
                    <div class="text-2xl font-black">${{ total.toFixed(2) }}</div>
                </div>
            </section>

            <footer>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-5">
                    <BaseButton
                        variant="secondary"
                        label="Cancelar"
                        class="!h-12"
                        @click="emit('close')"
                    />
                    <BaseButton
                        variant="primary"
                        label="Agregar al pedido"
                        class="!h-12"
                        :disabled="faltaSeleccionarSabor || productoNoDisponible"
                        @click="agregarAlPedido"
                    />
                </div>
            </footer>
        </template>
    </BaseModal>
</template>