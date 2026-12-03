import { reactive } from 'vue'

export type ToastType = 'success' | 'error' | 'warning' | 'info'

export interface Toast {
    id: number
    type: ToastType
    message: string
    title?: string
    duration: number
}

interface ToastOptions {
    title?: string
    duration?: number 
}

const MAX_TOASTS = 4
const toasts = reactive<Toast[]>([])
let nextId = 0

const remove = (id: number) => {
    const index = toasts.findIndex(t => t.id === id)
    if (index !== -1) toasts.splice(index, 1)
}

const push = (type: ToastType, message: string, options: ToastOptions = {}) => {
    const id = ++nextId
    const duration = options.duration ?? (type === 'error' ? 6000 : 4000)

    toasts.push({ id, type, message, title: options.title, duration })

    if (toasts.length > MAX_TOASTS) toasts.shift()

    if (duration > 0) setTimeout(() => remove(id), duration)

    return id
}

export function useToast() {
    return {
        toasts,
        remove,
        success: (message: string, options?: ToastOptions) => push('success', message, options),
        error: (message: string, options?: ToastOptions) => push('error', message, options),
        warning: (message: string, options?: ToastOptions) => push('warning', message, options),
        info: (message: string, options?: ToastOptions) => push('info', message, options),
    }
}