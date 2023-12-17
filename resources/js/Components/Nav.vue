<template>

    <div class="flex w-full mx-auto border-b-2 rounded-md border-emerald-800 py-4 bg-green-300 shadow-lg z-20">
        <Link :href="route('garage.index')" class="flex justify-start w-1/2 mx-auto hover:cursor-pointer" title="Main Page">
            <WebsiteIcon class="w-1/3"/>
            <h1 class="flex font-semibold text-2xl text-center items-center">Garage Sales</h1>
        </Link>
        <div class="w-1/6 items-center text-center m-auto">
            <!-- Perfil -->
            <Link v-if="!auth.user" :href="route('login')" class="m-auto p-3 text-center bg-slate-500 bg-opacity-50 hover:bg-opacity-95 border-2 rounded-xl border-slate-400"> Login </Link>
            <Dropdown v-else>
                <template #trigger>
                    <button class="flex items-center align-middle rounded-full ring-4 ring-green-800 ring-opacity-30 m-auto text-center text-xl font-bold bg-slate-200 overflow-hidden w-16 h-16 hover:shadow-xl hover:ring-opacity-80" title="Profile"> 
                        <img v-if="auth.user && auth.user.img" :src='"storage/"+auth.user.img' alt="Profile Image" class="w-full"/>
                        <p v-else class="w-full">
                            {{initials}}    
                        </p>
                    </button>
                </template>
                <template #content>
                    <DropdownLink v-if="!auth.garage" :href="route('garage.create')" method="get" as="button">
                        Create Sale
                    </DropdownLink>
                    <DropdownLink v-else :href="route('garage.edit', {id: auth.garage.id})" method="get" as="button">
                        Edit Garage
                    </DropdownLink>
                    <DropdownLink :href="route('logout')" method="post" as="button">
                        Log Out
                    </DropdownLink>
                </template>
            </Dropdown>
        </div>
    </div>

</template>

<script setup>

import WebsiteIcon from '@/SVG/website-icon.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';

import { usePage, Link } from '@inertiajs/inertia-vue3';
import { computed } from 'vue';

const auth = usePage().props.value.auth

const initials = computed(()=>{
    const i = auth.user.name.split(' ')
    return i[0].charAt(0)+i[1].charAt(0)
})
</script>

<style scoped>
</style>