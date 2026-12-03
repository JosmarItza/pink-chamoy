<template>
    <div class="min-h-[100dvh] relative overflow-hidden bg-gradient-to-br from-rp via-cr to-mg/50 flex items-center justify-center p-4">
        <!-- círculos difuminados del fondo -->
        <div class="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-mx/20 blur-2xl"></div>
        <div class="absolute -bottom-24 -right-16 w-96 h-96 rounded-full bg-ch/20 blur-2xl"></div>
        <div class="absolute top-1/3 right-1/3 w-48 h-48 rounded-full bg-mg/40 blur-2xl"></div>
        
        <div class="relative w-full max-w-5xl">
            <slot />
        </div>
    </div>
</template>