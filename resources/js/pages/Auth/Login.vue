<script setup>
import { Head, useForm } from '@inertiajs/vue3'

import AuthLayout from '@/Layouts/AuthLayout.vue'
import AuthCardLayout from '@/Layouts/Auth/AuthCardLayout.vue'
import BaseButton from '@/Components/ui/BaseButton.vue'
import BaseInput from '@/Components/ui/BaseInput.vue'
import AlertBox from '@/Components/ui/AlertBox.vue'

const form = useForm({
    email: '',
    password: '',
})

const submit = () => {
    form.post('/login/session', {
        onFinish: () => form.reset('password'),
    })
}
</script>

<template>
    <AuthLayout>
        <AuthCardLayout title="Bienvenido" description="Inicia sesión para tomar pedidos">
            <form class="mt-6 space-y-4" @submit.prevent="submit">
                <BaseInput
                    v-model="form.email"
                    label="Correo electrónico"
                    type="email"
                    icon="envelope"
                    iconSize="text-2xl"
                    iconWeight="font-lg"
                    autocomplete="email"
                    :error="form.errors.email"
                    required
                />

                <BaseInput
                    v-model="form.password"
                    label="Contraseña"
                    type="password"
                    icon="lock"
                    iconSize="text-2xl"
                    iconWeight="font-lg"
                    autocomplete="current-password"
                    :error="form.errors.password"
                    min="6"
                    required
                />

                <AlertBox v-if="form.errors.general" :label="form.errors.general"/>

                <BaseButton
                    type="submit"
                    class="w-full my-5"
                    label="Entrar"
                    icon="box-arrow-in-right"
                    icon-size="text-2xl"
                    icon-weight="font-bold"
                />
            </form>
        </AuthCardLayout>
    </AuthLayout>
</template>