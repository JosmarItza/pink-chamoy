<script setup lang="ts">
import BaseIcon from '@/Components/ui/BaseIcon.vue'

defineProps<{
    title: string
    description?: string
}>()

const categories = [
    { name: 'Tostinachos', icon: 'tostitos', custom: true },
    { name: 'Frappes', icon: 'cup-straw', custom: false },
    { name: 'Chamoyadas', icon: 'chamoyadas', custom: true },
    { name: 'Refrescos', icon: 'refresco', custom: true },
]
</script>

<template>
    <div class="grid md:grid-cols-2 rounded-[2.5rem] overflow-hidden shadow-2xl bg-white">
        <!-- Panel de marca (solo en pantallas md+) -->
        <aside class="hidden md:flex flex-col justify-between bg-gradient-to-br from-mx via-pink-500 to-ch text-white p-10 relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-48 h-48 rounded-full bg-white/10"></div>
            <div class="absolute -left-12 bottom-20 w-40 h-40 rounded-full bg-mg/30"></div>

            <div class="relative">
                <div class="w-16 h-16 rounded-3xl bg-white/20 flex items-center justify-center">
                    <BaseIcon name="frappes" size="36" />
                </div>
                <h1 class="text-5xl font-black mt-5 leading-none">Pink<br />Chamoy</h1>
                <p class="font-bold text-white/90 mt-3 text-lg">Frappes, chamoyadas y tostinachos</p>
            </div>

            <div class="relative grid grid-cols-2 gap-3 mt-8">
                <div v-for="c in categories" :key="c.name" class="rounded-3xl bg-white/20 backdrop-blur p-4 flex items-center gap-3 font-black">
                    <BaseIcon
                        v-if="c.custom"
                        :name="c.icon"
                        size="32"
                        class="shrink-0"
                    />
                    <i v-else :class="`bi bi-${c.icon} text-3xl`"></i>
                    {{ c.name }}
                </div>
            </div>

            <div class="relative font-bold text-white/80 mt-8">Punto de venta</div>
        </aside>

        <!-- Lado del formulario -->
        <section class="p-7 sm:p-12">
            <!-- logo compacto solo en móvil -->
            <div class="md:hidden flex items-center gap-3 mb-5">
                <div class="w-12 h-12 rounded-2xl bg-mx text-white flex items-center justify-center">
                    <i class="bi bi-cup-straw text-2xl"></i>
                </div>
                <b class="text-2xl text-mx font-black">Pink Chamoy</b>
            </div>

            <h2 class="text-4xl font-black text-mx">{{ title }}</h2>
            <p v-if="description" class="font-bold text-stone-500 mt-1">{{ description }}</p>

            <slot />
        </section>
    </div>
</template>