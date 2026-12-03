<script setup lang="ts">
import TabTostinachos from './TabTostinachos.vue'
import TabFrappes from './TabFrappes.vue'
import TabChamoyadas from './TabChamoyadas.vue'
import TabRefrescos from './TabRefrescos.vue'

</script>

<template>
    <section class="mt-3 grid grid-cols-4 gap-2">
        <TabTostinachos />
        <TabFrappes />
        <TabChamoyadas />
        <TabRefrescos />
    </section>
    <ProductCard variant="tostinachos" icon="triangle" name="Tostinachos Clasicos" :price="45   "/>
</template>