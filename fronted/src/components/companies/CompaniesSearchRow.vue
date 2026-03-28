<script setup>
import SearchInput from '@/components/tags/SearchInput.vue';
import SearchInputDate from '../tags/SearchInputDate.vue';
import { useFetchCompanies } from '@/stores/comany/getCompanies.js';
import {ref, reactive, watch } from 'vue';


const date = ref('')
const companinesStore = useFetchCompanies()

const company = reactive({
    name: "",
    email: "",
    password: ""
})
watch([() => company.name, () => company.email, ()=> company.password, date], ([newName, newEmail, newPassword, newDate]) => {
    const searchParams = new URLSearchParams()
    if(newName.trim()) searchParams.append('name', newName.trim())
    if(newEmail.trim()) searchParams.append('email', newEmail.trim())
    if(newPassword.trim()) searchParams.append('password', newPassword.trim())
    if(newDate){
        let d = newDate.split(':')
        searchParams.append('updatedAt[after]', d[0])
        searchParams.append('updatedAt[before]', d[1])
    }
    const url = searchParams.toString()? `?${searchParams.toString()}` : ""
    companinesStore.companiesGet(url)

})

function updateDate(val){
    date.value = val
}
</script>

<template>
    <div class="row ms-3 mt-3 me-3">
        
        <div class="col-3 ps-3 pe-0">
            <SearchInput v-model="company.name" placeholder="Kompaniya  qidirish" />
        </div>
        <div class="col-3 ps-3 pe-0">
            <SearchInput v-model="company.email" placeholder="Email qidirish" />
        </div>
        <div class="col-3 ps-3 pe-0">
            <SearchInput v-model="company.password" placeholder="Parol qidirish" />
        </div>
        <div class="col-3 ps-3 pe-0">
            <SearchInputDate @update:model-value="updateDate"/>
            <!-- <SearchInput input-type="date" placeholder="So’ngi faollikni qidirish" /> -->
        </div>
    </div>
</template>

<style scoped>

</style>