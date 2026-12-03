// composables/usePrinter.ts
import { ref } from 'vue'
import { construirTicket, type SaleData } from './ticketEscPos'

// ---- Tipos mínimos para Web Serial ----
interface PrinterPort {
    readable: ReadableStream<Uint8Array> | null
    writable: WritableStream<Uint8Array> | null
    open: (options: {
        baudRate: number
        dataBits: number
        stopBits: number
        parity: 'none'
        flowControl: 'none'
    }) => Promise<void>
    close: () => Promise<void>
}

interface SerialAPI {
    requestPort: () => Promise<PrinterPort>
    getPorts: () => Promise<PrinterPort[]>
}

declare global {
    interface Navigator {
        serial?: SerialAPI
    }
}

// ---- Estado compartido por toda la aplicación ----
const puertoImpresora = ref<PrinterPort | null>(null)
const estadoImpresora = ref('Desconectada')
const conectando = ref(false)
const imprimiendo = ref(false)
const conectada = ref(false)

const opcionesPuerto = {
    baudRate: 9600,
    dataBits: 8,
    stopBits: 1,
    parity: 'none' as const,
    flowControl: 'none' as const,
}

const BLOQUE = 256 // bytes por escritura
const PAUSA_MS = 30 // pausa entre bloques para no desbordar el buffer

const esperar = (ms: number) => new Promise((r) => setTimeout(r, ms))

function marcarDesconectada(estado = 'Desconectada') {
    puertoImpresora.value = null
    conectada.value = false
    estadoImpresora.value = estado
}

// Cierra el puerto actual ignorando errores (puede estar ya cerrado o la impresora apagada)
async function cerrarPuerto() {
    const puerto = puertoImpresora.value
    marcarDesconectada()

    if (!puerto) return

    try {
        await puerto.close()
    } catch (error) {
        console.warn('Al cerrar el puerto:', error)
    }
}

// Conectar o recuperar un puerto autorizado
async function conectar(solicitarPermiso = false) {
    if (!navigator.serial) {
        estadoImpresora.value = 'No compatible'
        throw new Error('Web Serial no está disponible en este navegador.')
    }

    if (conectando.value) return

    try {
        conectando.value = true
        estadoImpresora.value = 'Conectando...'

        let puerto: PrinterPort | undefined

        if (solicitarPermiso) {
            // El usuario autoriza el puerto (requiere un clic)
            puerto = await navigator.serial.requestPort()
        } else {
            const puertos = await navigator.serial.getPorts()

            if (puertos.length === 0) {
                marcarDesconectada('Requiere autorización')
                return
            }

            puerto = puertos[0]
        }

        if (!puerto.readable && !puerto.writable) {
            await puerto.open(opcionesPuerto)
        }

        if (!puerto.writable) {
            throw new Error('El puerto no está disponible para escritura.')
        }

        puertoImpresora.value = puerto
        conectada.value = true
        estadoImpresora.value = 'Conectada'
    } catch (error) {
        console.error('Error al conectar impresora:', error)
        marcarDesconectada()
        throw error
    } finally {
        conectando.value = false
    }
}

// Recuperar conexión al iniciar la aplicación
async function inicializarImpresora() {
    try {
        await conectar(false)
    } catch (error) {
        console.warn('No se pudo recuperar la impresora automáticamente:', error)
    }
}

// Escribe los bytes en bloques
async function enviar(datos: Uint8Array) {
    const puerto = puertoImpresora.value

    if (!puerto?.writable) {
        throw new Error('La impresora no está conectada.')
    }

    const writer = puerto.writable.getWriter()

    try {
        for (let i = 0; i < datos.length; i += BLOQUE) {
            await writer.write(datos.slice(i, i + BLOQUE))
            await esperar(PAUSA_MS)
        }
    } finally {
        writer.releaseLock()
    }
}

// Cierra y reabre el puerto ya autorizado
async function reconectar() {
    await cerrarPuerto()
    await conectar(false)

    if (!conectada.value) {
        throw new Error('No se pudo reconectar con la impresora.')
    }
}

// Imprimir ticket; si falla, reconecta e intenta una vez más
async function imprimirTicket(venta: SaleData) {
    if (imprimiendo.value) return

    try {
        imprimiendo.value = true

        const datos = construirTicket(venta)

        try {
            await enviar(datos)
        } catch (primerError) {
            console.warn('Falló la impresión, reintentando tras reconectar:', primerError)
            await reconectar()
            await enviar(datos)
        }

        estadoImpresora.value = 'Conectada'
    } catch (error) {
        console.error('Error al imprimir:', error)
        await cerrarPuerto()
        throw error
    } finally {
        imprimiendo.value = false
    }
}

export function usePrinter() {
    return {
        puertoImpresora,
        estadoImpresora,
        conectada,
        conectando,
        imprimiendo,
        conectar,
        inicializarImpresora,
        imprimirTicket,
    }
}