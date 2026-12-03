// utils/ticketEscPos.ts
// Genera los bytes ESC/POS del ticket para impresoras térmicas de 58 mm (32 caracteres).

export interface SaleItem {
    id: number
    qty: number
    unit_price: number | string
    product_name: string
    size?: { name: string } | null
    flavor?: string | null
}

export interface SaleData {
    paid_at?: string | Date | null
    total: number | string
    received: number | string
    order: {
        turno_number: string | number
        service_type: { name: string }
        items: SaleItem[]
    }
    payment_method: { name: string }
    user: { name: string }
}

const W = 32 // caracteres por línea en 58 mm
const ESC = 0x1b
const GS = 0x1d

// Acentos y ñ en la página de códigos CP858 (ESC t 19)
const CP858: Record<string, number> = {
    'á': 0xa0, 'é': 0x82, 'í': 0xa1, 'ó': 0xa2, 'ú': 0xa3,
    'ñ': 0xa4, 'Ñ': 0xa5, 'ü': 0x81, '¿': 0xa8, '¡': 0xad,
    'Á': 0xb5, 'É': 0x90, 'Í': 0xd6, 'Ó': 0xe0, 'Ú': 0xe9,
}

const aBytes = (s: unknown): number[] =>
    Array.from(
        String(s ?? '')
            .replace(/×/g, 'x')
            .replace(/·/g, '-')
            .replace(/[\u202f\u00a0]/g, ' ')
    ).map((ch) => {
        const c = ch.charCodeAt(0)
        return c < 128 ? c : (CP858[ch] ?? 0x3f) // '?' si no existe
    })

const dinero = (n: unknown) => '$' + Number(n || 0).toFixed(2)

// Texto a la izquierda y valor a la derecha, ocupando exactamente W columnas
const lr = (izq: string, der: string) => {
    izq = String(izq).slice(0, Math.max(0, W - der.length - 1))
    return izq + ' '.repeat(W - izq.length - der.length) + der
}

const formatFecha = (v?: string | Date | null) =>
    v
        ? new Date(v).toLocaleString('es-MX', {
              day: '2-digit',
              month: 'short',
              hour: '2-digit',
              minute: '2-digit',
              hour12: true,
          })
        : ''

export function construirTicket(venta: SaleData): Uint8Array {
    const out: number[] = []

    const raw = (...b: number[]) => out.push(...b)
    const linea = (s = '') => out.push(...aBytes(s), 0x0a)

    const centrar = () => raw(ESC, 0x61, 1)
    const izquierda = () => raw(ESC, 0x61, 0)
    const negrita = (on: boolean) => raw(ESC, 0x45, on ? 1 : 0)
    const grande = (on: boolean) => raw(GS, 0x21, on ? 0x11 : 0x00)
    const separador = () => linea('-'.repeat(W))

    const cambio = Math.max(0, Number(venta.received || 0) - Number(venta.total || 0))

    raw(ESC, 0x40) // inicializar
    raw(ESC, 0x74, 19) // página de códigos CP858

    // Encabezado
    centrar()
    negrita(true)
    grande(true)
    linea('PINK CHAMOY') // 11 caracteres, caben en doble ancho (16)
    grande(false)
    negrita(false)
    linea('Frappes - Chamoyadas')
    linea('Tostinachos')
    linea(formatFecha(venta.paid_at))

    // Turno y tipo de servicio
    izquierda()
    separador()
    negrita(true)
    linea(lr(`Turno ${venta.order.turno_number}`, venta.order.service_type.name))
    negrita(false)
    separador()

    // Productos
    for (const item of venta.order.items) {
        const subtotal = Number(item.unit_price) * Number(item.qty)
        linea(lr(`${item.qty} x ${item.product_name}`, dinero(subtotal)))

        const detalle = [item.size?.name, item.flavor].filter(Boolean).join(' - ')
        if (detalle) linea('  ' + detalle.slice(0, W - 2))
    }

    // Totales
    separador()
    negrita(true)
    linea(lr('TOTAL', dinero(venta.total)))
    negrita(false)
    linea(lr(`Pago: ${venta.payment_method.name}`, dinero(venta.total)))
    linea(lr('Recibido', dinero(venta.received)))
    linea(lr('Cambio', dinero(cambio)))

    // Pie
    linea()
    centrar()
    linea(`Atendió: ${venta.user.name}`)
    linea('Gracias por tu visita')
    raw(ESC, 0x64, 4) // avanzar 4 líneas para poder rasgar

    return new Uint8Array(out)
}