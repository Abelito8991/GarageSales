<template>
    <Head title="Create" />
    <div class="w-screen mx-auto flex">
        <Map :edit="true" :positionMarker="posMarker" @dragMarker="actInput" class="w-3/4">
    
        </Map>  
    
        <AsideLayout>
            <div>
                <h1 class="text-3xl text-slate-200 m-auto pt-8 text-center">Crear Venta de Garage</h1>
                <form @submit.prevent="submit" class="flex flex-col mt-8 mx-auto text-start items-center space-y-10">
                    <label for="imgGarage" class="flex justify-center hover:cursor-pointer w-24 h-24 overflow-hidden rounded-md" title="Cambiar Foto">
                        <UploadIcon v-if="!imagePreviewURL" class="w-full" />
                        <img v-if="imagePreviewURL" :src="imagePreviewURL" alt="Preview" class="w-full h-full">
                    </label>
                    <input type="file" name="imgGarage" id="imgGarage" @change="imageChanged" accept="image/jpg" class="hidden"> 
                    <div class="flex flex-col font-semibold">
                        <label for="addr" class="text-lg">Dirección de la venta</label>
                        <textarea id="addr" name="addr" v-model="form.addr" rows="3" class="text-sm resize-none"></textarea>
                    </div>
                    <div class="flex flex-col font-semibold">
                        <label for="phone" class="text-lg">Teléfono</label>
                        <input type="tel" name="phone" id="phone" v-model="form.phone" class="text-sm">
                    </div>
                    <!-- <div class="flex flex-col font-semibold">
                        <label for="schedule">Horario</label>
                        <input type="time" name="schedule" id="schedule">
                    </div> -->
                    <div class="flex flex-row font-semibold mx-auto text-center justify-evenly w-full">
                        <div class="flex flex-col w-1/4">
                            <label for="lat" class="text-lg">Latitud</label>
                            <input type="number" name="lat" id="lat" v-model="form.lat" class="text-sm" @change="act" step="0.000001">
                        </div>
                        <div class="flex flex-col w-1/4">
                            <label for="lng" class="text-lg">Longitud</label>
                            <input type="number" name="lng" id="lng" v-model="form.lng" class="text-sm" @change="act" step="0.000001">
                        </div>
                    </div>
                    <div>
                        <button type="submit" class="text-2xl py-4 px-8 border-2 border-slate-400" :disabled="form.procesing" >Guardar</button>
                    </div>
                </form>
            </div>
        </AsideLayout>
    </div>
</template>

<script setup>
import { Head, useForm } from '@inertiajs/inertia-vue3';
import AsideLayout from '@/Layouts/AsideLayout.vue';
import Map from '@/Components/Map.vue';
import { ref, onMounted } from 'vue';
import UploadIcon from '../SVG/upload-icon.vue';

onMounted(()=>{
    navigator.geolocation.getCurrentPosition((pos)=>{
        posMarker.value = [pos.coords.longitude, pos.coords.latitude]
        form.lat = pos.coords.latitude
        form.lng = pos.coords.longitude
    })
})

const props = defineProps({
    auth: Object,
})

const form = useForm({
    addr: '',
    phone: '',
    lat: 0,
    lng: 0,
    img: null,
})

const submit = ()=>{
    // console.log(form);
    form.transform((data)=>({
        ...data,
        user_id: props.auth.user.id,
    })).post('/garage',)
}

const posMarker = ref([0,0])
const imagePreviewURL = ref()

const act = ()=>{
    posMarker.value = [form.lng, form.lat]
}

const actInput = (lngLat)=>{
    form.lng = lngLat.lng.toFixed(6)
    form.lat = lngLat.lat.toFixed(6)
}

const imageChanged = (e)=>{
    const file = e.target.files
    imagePreviewURL.value = URL.createObjectURL(file[0])
    form.img = file[0]
}

</script>

<style scoped>
</style>