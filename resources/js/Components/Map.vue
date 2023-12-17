<template>
    <MapboxMap
    class="w-full h-screen"
    access-token="pk.eyJ1IjoiZXN0ZXZlejg5OTEiLCJhIjoiY2xhaDJ5cm1uMDM3ejNvcjUxY3RzdG1rYyJ9.jPj37fhuDjOg172ri9NIlQ"
    map-style="mapbox://styles/mapbox/streets-v11"
    @mb-created="(mapInstance) => {mapCreated(mapInstance)}"
    :zoom="1"
    :center="[-82.359631, 23.135253]"
    :bounds="[-85.390965, 23.455811, -74.024150, 19.605549]"
    >
    <MapboxMarker v-if="props && props.markers" v-for="marker in props.markers" :lng-lat="[marker.lng, marker.lat]"
    :popup="{
        anchor: 'bottom',
        closeButton: false,
        closeOnMove: true,
        maxWidth: 'none'
    }">
        <template v-slot:popup>
            <div class="w-full p-4">
                <GarageElement :garage="marker"></GarageElement>
            </div>
        </template>
            <div class="w-10">
                <GarageMarker class="w-full"/>
            </div>
            
    </MapboxMarker>
    <MapboxMarker v-if="props && props.edit" :draggable="props.edit" :lng-lat="props.positionMarker" @mb-dragend="drag"></MapboxMarker>
    <MapboxGeolocateControl :positionOptions="{ enableHighAccuracy:true, timeout:6000}" :trackUserLocation="true"></MapboxGeolocateControl>
    </MapboxMap>
</template>

<script setup>
import 'mapbox-gl/dist/mapbox-gl.css';
import {MapboxMap, MapboxMarker, MapboxGeolocateControl} from '@studiometa/vue-mapbox-gl';
import { ref } from 'vue';
import GarageMarker from '../SVG/garage-marker.vue';
import GarageElement from './GarageElement.vue';

const props = defineProps({
    markers: Object,
    edit: Boolean,
    positionMarker: Array,
})

const emit = defineEmits(['ready', 'dragMarker'])

const map = ref()

const mapCreated = (mapInstance)=>{
    map.value = mapInstance
    emit("ready", mapInstance)
    navigator.geolocation.getCurrentPosition((pos)=>{
        map.value.flyTo({center: [pos.coords.longitude, pos.coords.latitude], zoom: 12})
        // map.value.panTo([pos.coords.latitude, pos.coords.longitude],{zoom: 4})
    })
}

const drag = (marker)=>{
    emit("dragMarker", marker.target._lngLat)
}


</script>
  

