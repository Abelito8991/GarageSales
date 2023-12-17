<template>
    <article @click="$emit('garageCenter', [garage.lng, garage.lat])" class="group flex p-5 space-x-3 mx-auto w-4/5 items-center justify-start hover:cursor-pointer hover:bg-slate-400 hover:bg-opacity-20 hover:border-1  border-2 border-slate-500 border-opacity-80 rounded-xl">
        <div class="flex w-1/3 h-32 items-center overflow-hidden rounded-md m-auto">
            <img v-if="garage.img" :src='"storage/"+garage.img' class="w-fit h-fit" alt="Imagen Venta" lazy>
            <!-- PlaceHolder en caso de no tener imagen -->
            <!-- <img v-if="!garage.img" src="/img-placeholder.svg" alt="Sin Imagen" lazy class="w-1/4 h-fit rounded-sm"> -->
        </div>
        <div class="flex flex-col w-2/3 mx-auto">
            <div class="h-20 w-full flex flex-col text-start align-middle px-4 m-auto">
                <h3 class="w-full px-1 truncate group-hover:whitespace-pre">{{garage.addr}}</h3>
                <p v-if="dis !== undefined">{{distance([garage.lng, garage.lat])}} Km</p>
                <p>{{garage.open? 'Abierto':'Cerrado'}}</p>
            </div>
            <h2 class="text-lg mx-auto w-1/2 opacity-0 group-hover:opacity-100 transition duration-150 ease-out"> Centrar aqui </h2>
        </div>
    </article>
</template>

<script setup>
import mapboxGl from 'mapbox-gl';
import { ref } from 'vue';

defineProps({
    garage: Object
})

const dis = ref()

const distance = (lnglat)=>{
    const m = new mapboxGl.LngLat(lnglat[0],lnglat[1])
    navigator.geolocation.getCurrentPosition((pos)=>{
        dis.value = (m.distanceTo(new mapboxGl.LngLat(pos.coords.longitude, pos.coords.latitude))/ 1000).toFixed(2)
    }, null, {enableHighAccuracy:true})
    return dis.value
}

</script>

<style scoped>
</style>