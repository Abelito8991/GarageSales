<template>
    <h1 class="text-4xl text-black m-auto text-center">Garages</h1>
    <div id="garageList" class="flex flex-col mt-6 text-center items-center space-y-2 overflow-auto mb-2">
        <GarageElement v-for="garage in garages" :garage="garage" @garageCenter="centerMap" />
    </div>
    </template>

<script setup>
import GarageElement from '@/Components/GarageElement.vue';

defineProps({
    garages: Object
})

const emit = defineEmits(['centerMap'])

const centerMap = (center)=>{

    emit('centerMap', center)

}

</script>

<style scoped>
</style>