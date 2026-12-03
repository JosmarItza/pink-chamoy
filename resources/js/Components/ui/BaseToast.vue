<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useToast, type ToastType } from '@/composables/useToast'

const { toasts, remove } = useToast()
const mounted = ref(false)
onMounted(() => (mounted.value = true))
const styles: Record<ToastType, { icon: string; accent: string; iconColor: string }> = {
    success: { icon: 'check-circle-fill', accent: 'border-emerald-500', iconColor: 'text-emerald-500' },
    error: { icon: 'x-circle-fill', accent: 'border-red-500', iconColor: 'text-red-500' },
    warning: { icon: 'exclamation-triangle-fill', accent: 'border-amber-400', iconColor: 'text-amber-500' },
    info: { icon: 'info-circle-fill', accent: 'border-mx', iconColor: 'text-mx' },
}
</script>

<template>
    <Teleport to="body" v-if="mounted">
        <div
            class="pointer-events-none fixed inset-x-0 z-[9999] flex justify-end px-3 sm:px-4
                   top-[calc(4.5rem_+_env(safe-area-inset-top,0px))] md:top-3"
            aria-live="polite"
        >
            <TransitionGroup
                tag="div"
                class="relative flex w-72 max-w-full flex-col items-end gap-2 sm:w-96"
                enter-active-class="transition duration-300 ease-out"
                enter-from-class="opacity-0 -translate-y-4 sm:translate-y-0 sm:translate-x-8"
                enter-to-class="opacity-100 translate-y-0 sm:translate-x-0"
                leave-active-class="absolute right-0 transition duration-200 ease-in"
                leave-from-class="opacity-100 translate-x-0"
                leave-to-class="opacity-0 translate-x-8"
                move-class="transition-transform duration-300"
            >
                <div
                    v-for="toast in toasts"
                    :key="toast.id"
                    role="status"
                    class="pointer-events-auto flex w-full cursor-pointer items-start gap-3 rounded-2xl border-l-4 bg-white/95 px-3 py-2.5 text-left shadow-lg backdrop-blur-md"
                    :class="styles[toast.type].accent"
                    @click="remove(toast.id)"
                >
                    <i
                        :class="['bi', 'bi-' + styles[toast.type].icon, styles[toast.type].iconColor]"
                        class="mt-0.5 shrink-0 text-xl leading-none"
                    ></i>

                    <div class="min-w-0 flex-1">
                        <p v-if="toast.title" class="text-sm font-black leading-tight text-stone-800">
                            {{ toast.title }}
                        </p>
                        <p class="break-words text-sm font-bold leading-snug text-stone-600">
                            {{ toast.message }}
                        </p>
                    </div>

                    <button
                        type="button"
                        class="-m-1 shrink-0 cursor-pointer p-1 text-stone-400 active:scale-95"
                        aria-label="Cerrar notificación"
                        @click.stop="remove(toast.id)"
                    >
                        <i class="bi bi-x-lg text-sm leading-none"></i>
                    </button>
                </div>
            </TransitionGroup>
        </div>
    </Teleport>
</template>