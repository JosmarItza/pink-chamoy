<script setup>
import { computed, ref, onMounted, onBeforeUnmount, watch } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import BaseIcon from '../ui/BaseIcon.vue'

const page = usePage()
const path = computed(() => page.url.split('?')[0])

const pending = computed(() => page.props.pedidosPendientes ?? 0)
const user = computed(() => page.props.auth.user)

const isAdmin = computed(() => ['Administrador', 'SuperAdministrador'].includes(user.value?.role))

const items = [
    { label: 'Inicio', icon: 'inicio', custom: true, href: '/home', exact: true },
    { label: 'Nuevo', icon: 'plus', href: '/nuevo' },
    { label: 'Pedidos', icon: 'list', custom: true, href: '/pedidos', exact: true, badge: true },
    { label: 'Ventas', icon: 'currency-dollar', href: '/ventas' },
    { label: 'Productos', icon: 'frappes', custom: true, href: '/productos', admin: true },
    { label: 'Inventario', icon: 'box-seam', href: '/inventario', admin: true },
    { label: 'Reportes', icon: 'bar-chart-line', href: '/reportes', admin: true },
    { label: 'Usuarios', icon: 'people', href: '/usuarios', admin: true },
]

const isActive = (i) => i.exact ? path.value === i.href : path.value === i.href || path.value.startsWith(i.href + '/')

const open = ref(false)
const close = () => (open.value = false)

const logout = () => {
    close()
    router.post('/logout')
}

const onKey = (e) => {
    if (e.key === 'Escape') close()
}

onMounted(() => window.addEventListener('keydown', onKey))

onBeforeUnmount(() => {
    window.removeEventListener('keydown', onKey)
    document.body.classList.remove('overflow-hidden')
})

watch(open, (v) => document.body.classList.toggle('overflow-hidden', v))
watch(path, close)
</script>

<template>
    <header class="md:hidden fixed top-0 inset-x-0 z-30 h-20 pointer-events-none">
        <div class="absolute inset-0 bg-white/50 backdrop-blur-xl backdrop-saturate-200" style="-webkit-mask-image: linear-gradient(to bottom, black 55%, transparent 100%);mask-image: linear-gradient(to bottom, black 55%, transparent 100%);"></div>

        <div class="relative flex items-center gap-3 px-3 py-6 h-16 pointer-events-auto">
            <button
                type="button"
                class="w-12 h-12 rounded-2xl bg-mx text-white shadow flex items-center justify-center active:scale-95 cursor-pointer"
                aria-label="Abrir menú"
                :aria-expanded="open"
                @click="open = true"
            >
                <i class="bi bi-list text-3xl leading-none"></i>
            </button>

            <div class="flex items-center gap-2 font-black text-mx">
                <i class="bi bi-cup-straw text-xl"></i>
                <span>Pink Chamoy</span>
            </div>
        </div>
    </header>

    <Transition
        enter-active-class="transition-opacity duration-300"
        enter-from-class="opacity-0"
        leave-active-class="transition-opacity duration-300"
        leave-to-class="opacity-0"
    >
        <div
            v-if="open"
            class="md:hidden fixed inset-0 z-40 bg-black/30 backdrop-blur-sm"
            @click="close"
        ></div>
    </Transition>

    <nav
        class="fixed inset-y-0 left-0 z-50 w-24 border-r border-white/60 shadow-xl
               bg-white/75 backdrop-blur-xl backdrop-saturate-150
               flex flex-col items-center justify-start py-3 gap-1 p-1
               overflow-x-hidden overflow-y-auto hide-scrollbar
               transition-transform duration-300 ease-out
               md:static md:z-auto md:shadow-none md:translate-x-0 md:shrink-0
               md:bg-white md:backdrop-blur-none md:border-r-2 md:border-rp"
        :class="open ? 'translate-x-0' : '-translate-x-full'"
    >
        <div class="flex w-12 h-12 rounded-full bg-mx text-white items-center justify-center mb-1 shrink-0">
            <i class="bi bi-cup-straw text-2xl"></i>
        </div>

        <Link
            v-for="i in items.filter(item => !item.admin || isAdmin)"
            :key="i.href"
            :href="i.href"
            class="w-[5.25rem] shrink-0 min-h-[64px] rounded-2xl py-2 relative active:scale-95 flex flex-col items-center justify-center gap-0.5"
            :class="isActive(i) ? 'bg-mx text-white' : 'text-stone-600'"
            @click="close"
        >
            <BaseIcon
                v-if="i.custom"
                :name="i.icon"
                class="w-7 h-7 shrink-0"
            />

            <i
                v-else
                :class="['bi bi-' + i.icon + ' leading-none', i.icon === 'plus' ? 'text-4xl' : 'text-3xl']"
            ></i>

            <span class="text-[11px] font-extrabold leading-tight">{{ i.label }}</span>

            <span
                v-if="i.badge && pending > 0"
                class="absolute top-0 right-1 bg-ch text-white text-xs font-black rounded-full w-6 h-6 flex items-center justify-center"
            >{{ pending }}</span>
        </Link>

        <button
            type="button"
            class="cursor-pointer mt-auto w-[5.25rem] shrink-0 min-h-[64px] rounded-2xl text-stone-500 flex flex-col items-center justify-center active:scale-95"
            @click="logout"
        >
            <i class="bi bi-box-arrow-right text-2xl leading-none"></i>
            <span class="text-[11px] font-bold leading-tight">Salir</span>
        </button>
    </nav>
</template>