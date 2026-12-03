<script setup>
import { ref, computed } from 'vue'
import { Head, usePage, useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import PageHeader from '@/Components/PageHeader.vue'
import BaseButton from '@/Components/ui/BaseButton.vue'
import BaseInput from '@/Components/ui/BaseInput.vue'
import BaseCard from '@/Components/ui/BaseCard.vue'
import BaseModal from '@/Components/ui/BaseModal.vue'
import BaseProgressBar from '@/Components/ui/BaseProgressBar.vue'

const page = usePage()
const units = computed(() => page.props.units)
const ingredients = computed(() => page.props.ingredients)
const inventoryMovement = computed(() => page.props.inventoryMovement)
const products = computed(() => page.props.products ?? [])

const mostrarModal = ref(false)
const agregarIngrediente = ref(false)

const ingredienteForm = useForm({
    name: '',
    unit_id: null,
    stock: '',
    min_stock: '',
})

const selectedUnit = ref(null)

const selectUnit = (unit) => {
    selectedUnit.value = unit.id
    ingredienteForm.unit_id = unit.id
}
const selectedUnitName = computed(() =>
    units.value.find(unit => unit.id === selectedUnit.value)?.name ?? 'L'
)

const submitIngrediente = () => {
    ingredienteForm.post('/inventario/ingredientes/add', {
        preserveScroll: true,
        onSuccess: () => {
            ingredienteForm.reset()
            selectedUnit.value = null
            agregarIngrediente.value = false
        },
    })
}

const ingredienteSeleccionado = ref(null)

const movimientoForm = useForm({
    ingredient_id: null,
    type: '',
    quantity: '',
})

const formatDate = (date) => {
    if (!date) return ''

    const formatted = new Date(date).toLocaleString('es-MX', {
        timeZone: 'America/Mexico_City',
        day: '2-digit',
        month: 'short',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true,
    })

    return formatted.replace('.', '').replace(',', ',').replace('a. m.', 'a.m.').replace('p. m.', 'p.m.')
}

const seleccionarMovimiento = (type) => {
    movimientoForm.type = type
}

const abrirMovimiento = (ingredient) => {
    ingredienteSeleccionado.value = ingredient

    movimientoForm.reset()
    movimientoForm.ingredient_id = ingredient.id

    mostrarModal.value = true
}

const submitMovimiento = () => {
    movimientoForm.post('/inventario/movimientos/add', {
        preserveScroll: true,
        onSuccess: () => {
            movimientoForm.reset()
            ingredienteSeleccionado.value = null
            mostrarModal.value = false
        },
    })
}

const mostrarReceta = ref(false)
const recetaProducto = ref(null)

const recetaForm = useForm({
    product_id: null,
    recipe: [],
})

const recetaTexto = (product) =>
    product.ingredients.map(i => `${i.name} ${Number(i.pivot.qty)}`).join(' · ')

const unidadDe = (id) =>
    ingredients.value.find(i => i.id === id)?.unit?.slug ?? ''

const ingredienteTomado = (id, fila) =>
    recetaForm.recipe.some((r, j) => j !== fila && r.ingredient_id === id)

const recetaValida = computed(() =>
    recetaForm.recipe.every(r =>
        (!r.ingredient_id && !r.qty) || (r.ingredient_id && Number(r.qty) > 0)
    )
)

const abrirReceta = (product) => {
    recetaProducto.value = product
    recetaForm.reset()
    recetaForm.clearErrors()
    recetaForm.product_id = product.id
    recetaForm.recipe = product.ingredients.length ? product.ingredients.map(i => ({ ingredient_id: i.id, qty: Number(i.pivot.qty) })) : [{ ingredient_id: '', qty: '' }]
    mostrarReceta.value = true
}

const agregarFila = () => recetaForm.recipe.push({ ingredient_id: '', qty: '' })

const quitarFila = (k) => {
    recetaForm.recipe.splice(k, 1)
    if (!recetaForm.recipe.length) agregarFila()
}

const submitReceta = () => {
    if (!recetaValida.value) return

    recetaForm
        .transform((data) => ({
            ...data,
            recipe: data.recipe
                .filter(r => r.ingredient_id)
                .map(r => ({
                    ingredient_id: r.ingredient_id,
                    qty: Number(r.qty)
                })),
        }))
        .post('/inventario/recetas/add', {
            preserveScroll: true,
            onSuccess: () => {
                mostrarReceta.value = false
                recetaProducto.value = null
            },
        })
}
</script>

<template>
    <Head title="Inventario" />

    <AppLayout>
        <PageHeader title="Inventario" description="Existencias, movimientos y recetas. Las ventas descuentan ingredientes automáticamente.">
            <BaseButton variant="secondary" label="Nuevo ingrediente" icon="plus" icon-size="text-3xl" @click="agregarIngrediente = true"/>
        </PageHeader>

        <section class="grid grid-cols-2 lg:grid-cols-3 gap-2 sm:gap-3 mb-3">
            <BaseCard v-for="ingredient in ingredients" :key="ingredient.id" class="min-w-0">
                <h2 class="text-base sm:text-lg font-bold truncate">{{ ingredient.name }}</h2>
                <div class="text-2xl sm:text-3xl font-black text-mx">
                    {{ ingredient.stock }}
                    <span class="text-sm sm:text-base text-stone-500">
                        {{ ingredient.unit.slug }}
                    </span>
                </div>
                <BaseProgressBar :value="ingredient.stock" :min="ingredient.min_stock"/>
                <BaseButton variant="secondary" label="Registrar movimiento" class="mt-3 w-full text-xs sm:text-base" @click="abrirMovimiento(ingredient)"/>
            </BaseCard>
        </section>

        <section class="grid grid-cols-1 gap-3">
            <BaseCard>
                <header>
                    <b class="text-lg">Últimos movimientos</b>
                </header>
                <section>
                    <div v-for="movement in inventoryMovement" :key="movement.id">
                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1 sm:gap-2 border-t border-rp mt-2 pt-2 text-sm min-w-0">
                            <span class="min-w-0 break-words"><b>{{ movement.ingredient.name }}</b> · <span class="capitalize">{{ movement.type }}</span> · {{ movement.sale ?? null }}</span>
                            <span class="sm:shrink-0 text-stone-500 sm:text-inherit">{{ movement.qty }} {{ movement.ingredient.unit.slug }} · {{ formatDate(movement.created_at) }}</span>
                        </div>
                    </div>
                </section>
            </BaseCard>

            <BaseCard>
                <header>
                    <b class="text-lg">Recetas (por unidad, tamaño chico)</b>
                </header>
                <section>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6">
                        <div
                            v-for="product in products"
                            :key="product.id"
                            class="text-sm border-t border-rp mt-2 pt-2 min-w-0 flex items-start justify-between gap-2"
                        >
                            <div class="min-w-0">
                                <b>{{ product.name }}</b>
                                <div v-if="product.ingredients.length" class="text-stone-500 break-words">
                                    {{ recetaTexto(product) }}
                                </div>
                                <div v-else class="text-ch font-bold">
                                    Sin receta: no descuenta inventario
                                </div>
                            </div>

                            <BaseButton
                                :variant="product.ingredients.length ? 'secondary' : 'primary'"
                                :label="product.ingredients.length ? 'Editar' : 'Asignar'"
                                class="shrink-0 text-xs"
                                @click="abrirReceta(product)"
                            />
                        </div>
                    </div>
                </section>
            </BaseCard>
        </section>
    </AppLayout>

    <BaseModal :open="mostrarModal" @close="mostrarModal = false">
        <header class="flex justify-between">
            <div class="flex flex-wrap items-center gap-2">
                <b class="text-xl">
                    {{ ingredienteSeleccionado.name }}
                </b>

                <span class="text-sm text-stone-500">
                    Existencia: {{ ingredienteSeleccionado.stock }}
                    {{ ingredienteSeleccionado.unit.name ?? '' }}
                </span>
            </div>

            <BaseButton
                variant="secondary"
                icon="x-lg"
                @click="mostrarModal = false"
            />
        </header>

        <section>
            <div class="grid grid-cols-3 gap-2 mt-3">
                <BaseButton
                    label="Entrada"
                    :variant="movimientoForm.type === 'entrada' ? 'primary' : 'none'"
                    @click="seleccionarMovimiento('entrada')"
                />

                <BaseButton
                    label="Salida"
                    :variant="movimientoForm.type === 'salida' ? 'primary' : 'none'"
                    @click="seleccionarMovimiento('salida')"
                />

                <BaseButton
                    label="Merma"
                    :variant="movimientoForm.type === 'merma' ? 'primary' : 'none'"
                    @click="seleccionarMovimiento('merma')"
                />
            </div>

            <div class="mt-2">
                <BaseInput
                    v-model="movimientoForm.quantity"
                    type="number"
                    min="0.01"
                    step="any"
                    placeholder="Cantidad"
                    label="Cantidad"
                    required
                />

                <span class="text-xs text-stone-500">
                    Unidad: {{ ingredienteSeleccionado.unit.name ?? '' }}
                </span>
            </div>
        </section>

        <footer class="mt-3">
            <BaseButton
                label="Guardar"
                class="w-full"
                variant="primary"
                :loading="movimientoForm.processing"
                @click="submitMovimiento"
            />
        </footer>
    </BaseModal>

    <BaseModal :open="agregarIngrediente" @close="agregarIngrediente = false" width="max-w-lg">
        <header>
            <div class="flex gap-3 items-center">
                <div class="min-w-0">
                    <b class="text-xl sm:text-2xl font-black">Nuevo ingrediente</b>
                    <div class="text-sm font-bold text-stone-500">Se agrega al inventario y queda disponible para armar recetas y extras.</div>
                </div>
            </div>
        </header>
        <section class="mt-2 grid gap-3">
            <div>
                <BaseInput v-model="ingredienteForm.name" label="Nombre" required/>
            </div>
            <div>
                <label class="text-sm font-black mb-1 block">Unidad de medida</label>
                <div class="grid grid-cols-3 gap-2">
                    <BaseButton v-for="unit in units" :key="unit.id" :label="unit.name" :variant="selectedUnit === unit.id ? 'primary' : 'none'" @click="selectUnit(unit)"/>
                </div>
            </div>
            <div class="grid grid-cols-1 min-[420px]:grid-cols-2 gap-3 sm:gap-2">
                <div class="min-w-0">
                    <div class="flex items-end gap-2">
                        <BaseInput class="flex-1 min-w-0" min="0" type="number" label="Existencia inicial" v-model="ingredienteForm.stock" required/>
                        <b class="w-13 h-12 shrink-0 flex items-center text-sm font-bold text-stone-500 truncate">{{ selectedUnitName }}</b>
                    </div>
                </div>
                <div class="min-w-0">
                    <div class="flex items-end gap-2">
                        <BaseInput class="flex-1 min-w-0" type="number" min="0" label="Mínimo para alertar" v-model="ingredienteForm.min_stock" required/>
                        <b class="w-13 h-12 shrink-0 flex items-center text-sm font-bold text-stone-500 truncate">{{ selectedUnitName }}</b>
                    </div>
                </div>
            </div>
        </section>
        <footer class="grid grid-cols-1 sm:grid-cols-2 mt-3 gap-2">
            <div class="order-2 sm:order-1">
                <BaseButton variant="secondary" label="Cancelar" @click="agregarIngrediente = false"/>
            </div>
            <div class="order-1 sm:order-2">
                <BaseButton type="submit" variant="primary" label="Guardar ingrediente" :loading="ingredienteForm.processing" @click="submitIngrediente"/>
            </div>
        </footer>
    </BaseModal>

    <BaseModal :open="mostrarReceta" @close="mostrarReceta = false" width="max-w-lg">
        <template v-if="recetaProducto">
            <header>
                <b class="text-xl sm:text-2xl font-black">Receta de {{ recetaProducto.name }}</b>
                <div class="text-sm font-bold text-stone-500">
                    Cantidad que gasta una unidad en tamaño chico.
                </div>
            </header>

            <section class="mt-2">
                <div
                    v-for="(row, k) in recetaForm.recipe"
                    :key="k"
                    class="flex gap-2 mt-2 items-center"
                >
                    <select
                        v-model="row.ingredient_id"
                        class="flex-1 min-w-0 rounded-2xl border-2 border-rp bg-white px-3 py-3 font-bold outline-none focus:border-mx"
                    >
                        <option value="">Ingrediente</option>
                        <option
                            v-for="ing in ingredients"
                            :key="ing.id"
                            :value="ing.id"
                            :disabled="ingredienteTomado(ing.id, k)"
                        >
                            {{ ing.name }} ({{ ing.unit.slug }})
                        </option>
                    </select>

                    <div class="relative w-28 shrink-0">
                        <input
                            v-model="row.qty"
                            type="number"
                            min="0"
                            step="any"
                            inputmode="decimal"
                            placeholder="0"
                            class="w-full rounded-2xl border-2 border-rp bg-white px-3 py-3 pr-12 font-bold outline-none focus:border-mx"
                        />
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-stone-500">
                            {{ unidadDe(row.ingredient_id) }}
                        </span>
                    </div>

                    <BaseButton variant="secondary" icon="trash" @click="quitarFila(k)" />
                </div>

                <BaseButton
                    variant="secondary"
                    label="Agregar ingrediente"
                    icon="plus"
                    class="w-full mt-3"
                    @click="agregarFila"
                />

                <p class="text-xs text-stone-500 mt-2">
                    Mediano consume 1.25× y grande 1.5×.
                    <span v-if="!recetaForm.recipe.some(r => r.ingredient_id)">
                        Sin ingredientes no descuenta inventario.
                    </span>
                </p>

                <p v-if="Object.keys(recetaForm.errors).length" class="text-ch font-bold text-sm mt-2">
                    {{ Object.values(recetaForm.errors)[0] }}
                </p>
            </section>

            <footer class="grid grid-cols-1 sm:grid-cols-2 mt-3 gap-2">
                <div class="order-2 sm:order-1">
                    <BaseButton variant="secondary" label="Cancelar" @click="mostrarReceta = false" />
                </div>
                <div class="order-1 sm:order-2">
                    <BaseButton
                        variant="primary"
                        label="Guardar receta"
                        :loading="recetaForm.processing"
                        :disabled="!recetaValida"
                        @click="submitReceta"
                    />
                </div>
            </footer>
        </template>
    </BaseModal>
</template>