<script setup>
import SearchInput from '@/components/tags/SearchInput.vue';
import SearchInputDate from '../tags/SearchInputDate.vue';
import { useFetchClients } from '@/stores/client/getClients.js';
import {ref, reactive, watch } from 'vue';


const clientsSore = useFetchClients()

const date = ref('')

const client = reactive({
    givenName: "",
    email: "",
    password: "",
    company: ""
})

watch([()=>client.givenName, ()=>client.email, ()=>client.password, ()=>client.company, date], ([newName, newEmail, newPassword, newCompany, newDate]) => {
    const searchParams = new URLSearchParams()
    if(newName.trim()) searchParams.append('givenName', newName.trim())
    if(newEmail.trim()) searchParams.append('email', newEmail.trim())
    if(newPassword.trim()) searchParams.append('password', newPassword.trim())
    if(newCompany.trim()) searchParams.append('company', newCompany.trim())
    if(newDate){
        let d = newDate.split(':')
        searchParams.append('updatedAt[after]', d[0])
        searchParams.append('updatedAt[before]', d[1])
    }
    const url = searchParams.toString()? `?${searchParams.toString()}` : ""
    clientsSore.getClients(url)
})


function updateDate(val){
    date.value = val
}

</script>

<template>
    <div class="d-flex justify-content-between ms-3 mt-3 me-3">
        
        <div class="ps-3 pe-0">
            <SearchInput v-model="client.givenName" placeholder="Mijozlar  qidirish" />
        </div>
        <div class="ps-3 pe-0">
            <SearchInput v-model="client.email" placeholder="Email qidirish" />
        </div>
        <div class="ps-3 pe-0">
            <SearchInput v-model="client.password" placeholder="Parol qidirish" />
        </div>
        <div class="ps-3 pe-0">
            <SearchInput v-model="client.company" placeholder="Ishlash joyini qidirish" />
        </div>
        <div class="ps-3 pe-0">
            <SearchInputDate @update:model-value="updateDate"/>
        </div>
    </div>
</template>

<style scoped>

</style>