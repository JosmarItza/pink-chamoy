<template>
    <div class="print-layout">
        <slot />
    </div>
</template>

<style>
@media print {
    @page {
        size: 58mm auto;
        margin: 2mm;
    }

    body * {
        visibility: hidden !important;
    }

    #ticket,
    #ticket * {
        visibility: visible !important;
    }

    #ticket {
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
        width: 54mm !important;
        max-width: 54mm !important;
        padding: 0 !important;
        margin: 0 !important;
        background: white !important;
        color: black !important;
        font-size: 11px !important;
        box-shadow: none !important;
    }

    #ticket .text-stone-500 {
        color: #444 !important;
    }

    .print-hidden {
        display: none !important;
    }
}
</style>