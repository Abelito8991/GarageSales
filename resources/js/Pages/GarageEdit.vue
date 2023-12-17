<template>
    <Head title="Create" />
    <div class="w-screen mx-auto flex">
        <Map :edit="true" :positionMarker="posMarker" @dragMarker="actInput" class="w-3/4">
    
        </Map>  
    
        <AsideLayout>
            <div>
                <h1 class="text-3xl text-slate-200 m-auto pt-8 text-center">Editar Garage</h1>
                <form @submit.prevent="submit" enctype="multipart/form-data" class="flex flex-col mt-8 mx-auto text-start items-center space-y-10">
                    <label for="imgGarage" class="flex justify-center hover:cursor-pointer w-24 h-24 overflow-hidden rounded-md" title="Cambiar Foto">
                        <UploadIcon v-if="!imagePreviewURL && props.garage.img===''" class="w-full" />
                        <img v-if="!imagePreviewURL && props.garage.img" :src="'/storage/'+props.garage.img" alt="Actual" class="w-full h-full">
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
                    <div class="flex flex-col space-y-4">
                        <button type="submit" class="text-2xl py-4 px-8 border-2 border-slate-400" :disabled="form.procesing" >Guardar</button>
                        <button type="button"  @click="destroy" class="text-2xl py-4 px-8 border-2 border-red-600 hover:bg-red-700" :disabled="form.procesing" >Eliminar</button>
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
import { ref} from 'vue';
import UploadIcon from '../SVG/upload-icon.vue';
import { Inertia } from '@inertiajs/inertia';


const props = defineProps({
    auth: Object,
    garage: Object
})

const form = useForm({
    addr: props.garage.addr,
    phone: props.garage.phone,
    lat: props.garage.lat,
    lng: props.garage.lng,
    img: null,
})

const destroy = ()=>{
    form.delete('/garage/'+props.garage.id)
}

const submit = ()=>{
    Inertia.post('/garage/'+props.garage.id,{
        _method: 'put',
        addr: form.addr,
        phone: form.phone,
        lat: form.lat,
        lng: form.lng,
        img: form.img,
    })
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