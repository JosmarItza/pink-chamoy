<script setup>
import { ref } from 'vue'
import ProductCard from './ProductCard.vue'
import ProductModal from '../Modals/ProductModal.vue'

const props = defineProps({
    products: {
        type: Array,
        default: () => []
    },
    sizes: {
        type: Array,
        default: () => []
    },
})
const mostrarModal = ref(false)
const selectedProduct = ref(null)
const emit = defineEmits(['add-to-cart'])

const seleccionarProducto = (product) => {
    selectedProduct.value = product
    mostrarModal.value = true
}

const cerrarModal = () => {
    mostrarModal.value = false
    selectedProduct.value = null
}
</script>
<template>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
        <ProductCard
            v-for="product in props.products"
            :key="product.id"
            :variant="product.category.lowercasname"
            :icon="product.category.icon"
            :name="product.name"
            :price="product.price"
            @click="seleccionarProducto(product)"
        />
    </div>

    <ProductModal
        :open="mostrarModal"
        :product="selectedProduct"
        :sizes="sizes"
        @close="cerrarModal"
        @add-to-cart="emit('add-to-cart', $event)"
    />
</template>