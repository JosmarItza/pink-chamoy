<script setup>
import { computed, ref } from 'vue'
import { Head, usePage, useForm, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import PageHeader from '@/Components/PageHeader.vue';
import BaseButton from '@/Components/ui/BaseButton.vue';
import BaseInput from '@/Components/ui/BaseInput.vue';
import BaseSearchInput from '@/Components/ui/BaseSearchInput.vue';
import BaseCard from '@/Components/ui/BaseCard.vue';
import BaseModal from '@/Components/ui/BaseModal.vue';
import CategoryTile from '@/Components/ui/CategoryTile.vue';
import BaseSelect from '@/Components/ui/BaseSelect.vue';
import BaseIcon from '@/Components/ui/BaseIcon.vue';

const page = usePage()
const admins = computed(() => page.props.admins)
const empleados = computed(() => page.props.empleados)
const roles = computed(() => page.props.roles)
const superAdmin = computed(() => page.props.superAdmin)
console.log(superAdmin)

const rolesOption = computed(() =>
    page.props.roles.map(role => ({
        label: role.name,
        value: role.id,
    }))
)
const form = useForm({
    name: '',
    role_id: null,
    email: '',
    password: '',
})
const crearUsuario = () => {
    form.post('/usuarios/add', {
        onSuccess: () => {
            form.reset()
        },
    })
}
const mostrarModal = ref(false)

/**
 * Boton para abrir modal: @click="mostrarModal = true"
 * modal referencia: :open="mostrarModal" @close="mostrarModal = false"
 */
const cambiarEstado = (empleado) => {
    router.patch(`/usuarios/${empleado.id}`, {
        active: !empleado.active,
    })
}
</script>


<template>
    <Head title="Usuarios" />

    <AppLayout>
        <PageHeader
            title="Usuarios"
            description="Empleados y administradores"
        />
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 mb-3">
            <BaseCard v-for="sa in superAdmin" class="bg-white rounded-3xl shadow-sm border border-rp p-4 flex flex-col sm:flex-row sm:items-center gap-3 min-w-0">
                <div class="w-12 h-12 shrink-0 rounded-full bg-rp text-mx flex items-center justify-center">
                    <BaseIcon name="corona" size="24" />
                </div>
                <div class="flex-1 min-w-0">
                    <b>{{sa.name}} (SuperAdmin)</b>
                    <div class="text-sm text-stone-500 break-words">
                        {{sa.role.name}}
                    </div>
                </div>
                <BaseButton label="Activo" variant="secondary" disabled class="w-full sm:w-auto"/>
            </BaseCard>
            <BaseCard v-for="admin in admins" class="bg-white rounded-3xl shadow-sm border border-rp p-4 flex flex-col sm:flex-row sm:items-center gap-3 min-w-0">
                <div class="w-12 h-12 shrink-0 rounded-full bg-rp text-mx flex items-center justify-center">
                    <BaseIcon name="corona" size="24" />
                </div>
                <div class="flex-1 min-w-0">
                    <b>{{admin.name}} (Admin)</b>
                    <div class="text-sm text-stone-500 break-words">
                        {{admin.role.name}}
                    </div>
                </div>
                <BaseButton :label="admin.active ? 'Activo' : 'Inactivo'" variant="secondary" class="w-full sm:w-auto" @click="cambiarEstado(admin)"/>
            </BaseCard>
        </section>
        <section class="mb-5">
            <BaseCard>
                <header>
                    <b class="text-lg">Nuevo Usuario</b>
                </header>
                <section class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <BaseInput placeholder="Nombre" v-model="form.name" :error="form.errors.name"/>
                    <BaseSelect :options="rolesOption" v-model="form.role_id"/>
                    <BaseInput placeholder="Correo" v-model="form.email" :error="form.errors.email"/>
                    <BaseInput placeholder="Contraseña" type="password" v-model="form.password" :error="form.errors.password" min="6"/>
                </section>
                <div class="flex items-center gap-2 mt-3 w-full md:w-auto">
                    <BaseButton @click="crearUsuario" icon="plus" icon-weight="font-bold" icon-size="text-3xl" label="Agregar usuario" :disabled="form.processing"/>
                </div>
            </BaseCard>
            <div class="grid grid-cols-3 gap-3 mt-3">
                <BaseCard v-for="empleado in empleados" class="bg-white rounded-3xl shadow-sm border border-rp p-4 flex flex-col sm:flex-row sm:items-center gap-3 min-w-0">
                    <div class="w-12 h-12 shrink-0 rounded-full bg-rp text-mx flex items-center justify-center">
                        <i class="bi bi-person text-2xl"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <b>{{empleado.name}}</b>
                        <div class="text-sm text-stone-500 break-words">
                            {{empleado.role.name}}
                        </div>
                    </div>
                    <BaseButton :label="empleado.active ? 'Activo' : 'Inactivo'" variant="secondary" @click="cambiarEstado(empleado)" class="w-full sm:w-auto"/>
                </BaseCard>
            </div>
        </section>
    </AppLayout>
</template>