<template>

    <aside class="bg-green-300 h-screen w-1/4 overflow-x-hidden pb-5">
        <Nav class="mb-4 sticky top-0"/>
        <slot>
            
        </slot>
    </aside>

</template>

<script setup>
import Nav from '@/Components/Nav.vue';

</script>

<style scoped>
</style>