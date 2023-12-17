<template>
    <Head title="Welcome" />

    <div class="w-screen mx-auto flex">
        <Map :markers="garages" @ready="ready" class="w-3/4">

        </Map>
        <AsideLayout @scroll="scrollHandler">
            <!-- Lista de Garages -->
            <GarageList @centerMap="centerMap" :garages="garages"/>
            <div v-if="cargando"  id="loader" class="py-5 px-5 m-auto w-4/5 h-24 flex align-middle items-center text-center border-2 border-slate-500 border-opacity-80 rounded-xl">
                <div class="w-1/3">
                    <LoaderSpinner/>
                </div>
                <h1 class="text-3xl w-1/3">Cargando Contenido</h1>
            </div>
        </AsideLayout>
    </div>

</template>


<script setup>
import { ref, onMounted } from 'vue';
import { Head } from '@inertiajs/inertia-vue3';
import AsideLayout from '../Layouts/AsideLayout.vue';
import Map from '@/Components/Map.vue';
import axios from 'axios';
import GarageList from '../Components/GarageList.vue';
import LoaderSpinner from '@/Components/LoaderSpinner.vue';

const map = ref()
const cargando = ref(true)
const garages = ref([])
const paginator = ref(null)

onMounted(async ()=>{
    cargando.value = true
    paginator.value = (await axios.get('api/garages')).data.garages
    garages.value.push(...paginator.value.data)
    cargando.value = false
})

const ready = (mapReference) =>{
    map.value = mapReference
}

const centerMap = (center)=>{

    map.value.flyTo({
        center,
        zoom: 14
    })

}

const scrollHandler = async (e)=>{

    if((e.target.getBoundingClientRect().bottom + 150  >= document.getElementById("garageList").getBoundingClientRect().bottom) && !cargando.value && paginator.value.next_page_url){
        cargando.value = true
        paginator.value = (await axios.get(paginator.value.next_page_url)).data.garages
        garages.value.push(...paginator.value.data)
        console.log(garages.value.length);
        cargando.value = false
    }

}

</script>