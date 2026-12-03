<script setup>
import { computed, ref } from 'vue'
import { Head, usePage, useForm, router  } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import PageHeader from '@/Components/PageHeader.vue'
import BaseButton from '@/Components/ui/BaseButton.vue'
import BaseInput from '@/Components/ui/BaseInput.vue'
import BaseSearchInput from '@/Components/ui/BaseSearchInput.vue'
import BaseCard from '@/Components/ui/BaseCard.vue'
import BaseModal from '@/Components/ui/BaseModal.vue'
import CategoryTile from '@/Components/ui/CategoryTile.vue'
import BaseSelect from '@/Components/ui/BaseSelect.vue'
import BaseIcon from '@/Components/ui/BaseIcon.vue'

const page = usePage()

const category = computed(() => page.props.category)
const product = computed(() => page.props.product)
const extras = computed(() => page.props.extras)

const mostrarModal = ref(false)
const editarModal = ref(false)
const productoEditar = ref(null)
const abrirEditarModal = (item) => {
    productoEditar.value = item

    form.clearErrors()
    form.name = item.name
    form.category_id = item.category_id
    form.price = item.price
    form.has_sizes = item.has_sizes
    form.flavors = item.flavors?.map(flavor => flavor.name).join(', ') ?? ''

    editarModal.value = true
}

const form = useForm({
    name: '',
    category_id: 4,
    price: '',
    flavors: [],
    has_sizes: 0,
})
const extraForm = useForm({
    name: '',
    price: '',
    category_ids: [],
})
const toggleExtraCategory = (categoryId) => {
    if (extraForm.category_ids.includes(categoryId)) {
        extraForm.category_ids = extraForm.category_ids.filter(id => id !== categoryId)
    } else {
        extraForm.category_ids.push(categoryId)
    }
}
const toggleCategoryExtra = (extra, categoryId) => {
    const existe = extra.categories.some(cat => cat.id === categoryId)

    if (existe) {
        extra.categories = extra.categories.filter(cat => cat.id !== categoryId)
    } else {
        const categorySelected = category.value.find(cat => cat.id === categoryId)
        if (categorySelected) {
            extra.categories.push(categorySelected)
        }
    }
}
const selectedCategoryIcon = computed(() => category.value.find(item => item.id === form.category_id)?.icon ?? 'frappes')
const toggleProductStatus = (item) => {
    router.patch(`/productos/${item.id}/status`, {}, {
        preserveScroll: true,
        onError: (errors) => {
            console.log('Error al cambiar el estado:', errors)
        },
    })
}
const prepararSabores = () => {
    const saboresActuales = productoEditar.value?.flavors ?? []

    return form.flavors.split(',').map(nombre => nombre.trim()).filter(nombre => nombre !== '').map(nombre => {
            const existente = saboresActuales.find(
                flavor => flavor.name.toLowerCase() === nombre.toLowerCase()
            )
            return existente ? existente.id : nombre
        })
}
const actualizarProducto = () => {
    if (!productoEditar.value) return

    form.transform(data => ({
        ...data,
        price: Number(data.price),
        flavors: prepararSabores(),
    })).patch(`/productos/${productoEditar.value.id}`, {
        preserveScroll: true,

        onSuccess: () => {
            form.reset()
            productoEditar.value = null
            editarModal.value = false
        },
    })
}
const submit = () => {
    form.transform(data => ({...data, price: Number(data.price), }))
    .post('/productos/add', 
    {
        preserveScroll: true,

        onSuccess: () => {
            form.reset()
            mostrarModal.value = false
        },
    })
}
const eliminarProducto = (item) => {
    console.log('ID del producto a eliminar:', item.id)

    router.delete(`/productos/${item.id}`, {
        preserveScroll: true,
    })
}
const submitExtra = () => {
    extraForm.transform(data => ({
        ...data,
        price: Number(data.price),
    })).post('/extra/add', {
        preserveScroll: true,

        onSuccess: () => {
            extraForm.reset()
        },

        onError: (errors) => {
            console.log('Errores al registrar extra:', errors)
        },
    })
}
const actualizarExtra = (extra) => {
    router.patch(`/extra/${extra.id}`, {
        name: extra.name,
        price: Number(extra.price),
        category_ids: extra.categories.map(cat => cat.id),
    }, {
        preserveScroll: true,
    })
}
const eliminarExtra = (extra) => {
    router.delete(`/extra/${extra.id}`, {
        preserveScroll: true,
    })
}
</script>
<template>
    <Head title="Productos" />

    <AppLayout>
        <PageHeader
            title="Productos y extras"
            description="Los cambios se reflejan al instante en Nuevo pedido"
        >
            <div class="w-full sm:w-auto">
                <BaseButton icon="plus" label="Nuevo Producto" @click="mostrarModal = true"/>
            </div>
        </PageHeader>

        <!-- Productos -->
        <BaseCard v-for="cat in category" :key="cat.id" class="mb-3 p-3 sm:p-4">
            <header class="text-lg sm:text-xl flex items-center gap-2 text-mx">
                <BaseIcon :name="cat.icon" size="24" />
                <b>{{ cat.name }}</b>
            </header>
        
            <section v-for="item in product.filter(product => product.category_id === cat.id)" :key="item.id" class="grid grid-cols-[3.5rem_minmax(0,1fr)] sm:flex sm:items-center gap-3 mt-2 border-t border-rp pt-3">
                <div class="w-14 h-14 sm:w-14 sm:h-14 shrink-0">
                    <CategoryTile :category="cat.icon" display="icon" />
                </div>
            
                <div class="min-w-0 sm:flex-1 font-black">
                    {{ item.name }}
                
                    <div class="text-xs text-stone-500 font-semibold">
                        {{ item.flavors.map(flavor => flavor.name).join(', ') || 'Sin sabores registrados' }}
                    </div>
                </div>
            
                <div class="col-span-2 sm:col-span-1 flex items-center justify-end gap-2 sm:ml-auto">
                    <b class="text-lg text-mx mr-auto sm:mr-2">
                        ${{ item.price }}
                    </b>
                
                    <div class="w-11 shrink-0">
                        <BaseButton variant="secondary" icon="pencil" @click="abrirEditarModal(item)"/>
                    </div>
                
                    <div class="w-20 shrink-0">
                        <BaseButton variant="secondary" :label="item.active ? 'Activo' : 'Inactivo'"  @click="toggleProductStatus(item)"/>
                    </div>
                
                    <div class="w-11 shrink-0">
                        <BaseButton
                            variant="secondary"
                            icon="trash"
                            @click="eliminarProducto(item)"
                        />
                    </div>
                </div>
            </section>
        
            <div v-if="!product.some(item => item.category_id === cat.id)" class="text-sm text-stone-500 text-center py-5 border-t border-rp mt-2">
                No hay productos registrados en esta categoría.
            </div>
        </BaseCard>

        <!-- Extras -->
        <BaseCard class="p-3 sm:p-4">
            <header class="text-lg sm:text-xl flex items-center gap-2 text-mx">
                <i class="bi bi-stars"></i>
                <b>Extras</b>
            </header>
            <section v-for="extra in extras" :key="extra.id" class="mt-2 border-t border-rp pt-3">
                <div class="flex flex-col sm:flex-row sm:items-start gap-2">
                    <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2 flex-1 min-w-0">
                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <BaseInput v-model="extra.name" class="flex-1 min-w-0 sm:flex-none sm:w-60"/>
                        
                            <BaseInput v-model="extra.price" min="0" type="number" class="w-24 shrink-0 sm:w-30"/>
                        </div>
                        <div class="grid grid-cols-2 gap-2 w-full sm:flex sm:flex-wrap sm:items-center sm:w-auto text-xs">
                            <BaseButton
                                v-for="cat in category"
                                :key="cat.id"
                                :label="cat.name"
                                :variant="extra.categories.some(extraCategory => extraCategory.id === cat.id) ? 'primary' : 'none'"
                                :icon="cat.icon"
                                :custom-icon="true"
                                class="sm:shrink-0"
                                @click="toggleCategoryExtra(extra, cat.id)"
                            />
                        </div>
                    
                    </div>
                
                    <div class="shrink-0 flex items-center justify-end gap-2 w-full sm:w-auto">
                        <BaseButton icon="restar" :custom-icon="true" variant="secondary" @click="actualizarExtra(extra)"/>
                        <BaseButton variant="secondary" icon="trash" @click="eliminarExtra(extra)"/>
                    
                    </div>
                </div>
            </section>
            <div v-if="extras.length === 0" class="text-sm font-bold text-stone-500 text-center py-5 border-t border-rp mt-2">
                No hay extras registrados.
            </div>

            <!-- Agregar extra -->
            <footer class="mt-4 flex flex-col gap-3">
                <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2 min-w-0">
                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <BaseInput v-model="extraForm.name" placeholder="Nuevo extra" class="flex-1 min-w-0 sm:flex-none sm:w-60"/>
                        <BaseInput v-model="extraForm.price" placeholder="Precio" type="number" min="0" class="w-24 shrink-0 sm:w-30"/>
                    </div>
                
                    <div class="grid grid-cols-2 gap-2 w-full sm:flex sm:flex-wrap sm:items-center sm:w-auto text-xs">
                        <BaseButton
                            v-for="cat in category"
                            :key="cat.id"
                            :label="cat.name"
                            :variant="extraForm.category_ids.includes(cat.id) ? 'primary' : 'none'"
                            :icon="cat.icon"
                            :custom-icon="true"
                            class="sm:shrink-0"
                            @click="toggleExtraCategory(cat.id)"
                        />
                    </div>
                </div>
                <div class="w-full sm:w-60">
                    <BaseButton label="Agregar extra" icon="plus" :loading="extraForm.processing" :disabled="extraForm.processing || !extraForm.name || extraForm.price === '' || Number(extraForm.price) < 0 || extraForm.category_ids.length === 0" @click="submitExtra"/>
                </div>
            </footer>
        </BaseCard>
    </AppLayout>
    
    <BaseModal :open="mostrarModal" @close="mostrarModal = false" width="max-w-xl">
        <header class="flex items-center justify-between">
            <b class="text-2xl font-black text-mx">Nuevo Producto</b>
            <BaseButton icon="x-lg" variant="secondary" @click="mostrarModal = false"/>
        </header>
        <section class="py-3">
            <div class="mt-3">
                <CategoryTile :category="selectedCategoryIcon" display="icon" :iconSize="64" class="!h-32"/>
            </div>
        
            <BaseInput v-model="form.name" label="Nombre" class="mt-2"/>
        
            <div class="mt-2">
                <label class="text-sm font-black">Categoría</label>
            
                <div class="grid grid-cols-2 gap-2 mt-2">
                    <BaseButton
                        v-for="item in category"
                        :key="item.id"
                        :variant="form.category_id === item.id ? 'primary' : 'none'"
                        :icon="item.icon"
                        :label="item.name"
                        :custom-icon="true"
                        @click="form.category_id = item.id"
                    />
                </div>
            </div>
        
            <BaseInput v-model="form.price" label="Precio base" min="0" class="mt-2"/>
        
            <BaseInput v-model="form.flavors" label="Sabores (separados por coma)" class="mt-2"/>
        </section>
        <footer class="grid gap-3">
            <BaseButton
                :label="form.has_sizes === 1 ? 'Con tamaños (chico, mediano, grande)' : 'Sin tamaños'"
                :variant="form.has_sizes === 1 ? 'primary' : 'none'"
                @click="form.has_sizes = form.has_sizes === 1 ? 0 : 1"
            />
        
            <BaseButton label="Guardar" :loading="form.processing" :disabled="form.processing || !form.name || !form.category_id || !form.price" @click="submit"/>
        </footer>
    </BaseModal>

    <BaseModal :open="editarModal" @close="editarModal = false" width="max-w-xl">
        <header class="flex items-center justify-between">
            <b class="text-2xl font-black text-mx">Editar producto</b>
            <BaseButton icon="x-lg" variant="secondary" @click="editarModal = false"/>
        </header>

        <section class="py-3">
            <div class="mt-3">
                <CategoryTile :category="selectedCategoryIcon" display="icon" :iconSize="64" class="!h-32"/>
            </div>

            <BaseInput v-model="form.name" label="Nombre" class="mt-3"/>

            <div class="mt-2">
                <label class="text-sm font-black">Categoría</label>
                <div class="grid grid-cols-2 gap-2 mt-2">
                    <BaseButton
                        v-for="item in category"
                        :key="item.id"
                        :variant="form.category_id === item.id ? 'primary' : 'none'"
                        :icon="item.icon"
                        :label="item.name"
                        :custom-icon="true"
                        @click="form.category_id = item.id"
                    />
                </div>
            </div>
            <BaseInput v-model="form.price" label="Precio base" type="number" min="0" class="mt-2"/>
            <BaseInput v-model="form.flavors" label="Sabores" class="mt-2"/>
        </section>

        <footer class="grid gap-3">
            <BaseButton 
                :label="form.has_sizes === 1 ? 'Con tamaños (chico, mediano, grande)' : 'Sin tamaños'" 
                :variant="form.has_sizes === 1 ? 'primary' : 'none'" 
                @click="form.has_sizes = form.has_sizes === 1 ? 0 : 1"/>
            <BaseButton
                label="Guardar"
                :loading="form.processing"
                :disabled="form.processing || !form.name || !form.category_id || !form.price"
                @click="actualizarProducto"
            />
        </footer>
    </BaseModal>
</template>