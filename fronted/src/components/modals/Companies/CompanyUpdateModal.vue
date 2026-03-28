<script setup>
import { reactive, ref, watch } from 'vue';
import FormInput from '../../tags/FormInput.vue';
import { useUpdateCompany } from '@/stores/comany/updateCompany.js';
import AllertModal from '../AllertModal.vue';
import { useFetchCompanies } from '@/stores/comany/getCompanies.js';
import AllertErrorModal from '../AllertErrorModal.vue';

const modalOpen =ref(null)
const errorModalOpen = ref(null)

const {companyDate} = defineProps({
    companyDate: {
        type: Object,
        required: true
    }
})

const company = reactive({
    name: '',
    email: '',
    password: '',
})

watch(() => companyDate, (newCompany) => {
    if (newCompany) {
        company.name = newCompany.name || ''
        company.email = newCompany.email || ''
        company.password = newCompany.password || ''
    }
}, { immediate: true, deep: true })

function update(){
    useUpdateCompany().updateCompany(company, companyDate.id)
    .then(() => {
        modalOpen.value.openModal()
        useFetchCompanies().companiesGet()
    })
    .catch(() => {
        errorModalOpen.value.openModalError()
    })
}


</script>
<template>
    <div class="modal fade" 
         id="companyUpdateModal" 
         data-bs-keyboard="false" 
         tabindex="-1" 
         style="background-color:">
         
        <div class="modal-dialog modal-dialog-centered" >
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title poppins-semibold"
                        style="font-size: 13px; color: #171717;"
                        >
                        Kompaniya ma'lumotlarini kriting
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <FormInput v-model="company.name" 
                               label-name="Kompaniya nomi*" />
                    <FormInput v-model="company.email" 
                               label-name="Email*" />
                    <FormInput v-model="company.password" 
                               label-name="Parol*" />
                </div>
                <div @click="update()" class="modal-footer">
                    <button type="button" 
                            class="btn btn-primary"
                            data-bs-dismiss="modal" 
                            aria-label="Close">O'zgartirish</button>
                </div>
            </div>
        </div>
    </div>
    <AllertModal ref="modalOpen" message="Ma’lumotlat muaffaqiyatli o’zgartirildi" />
    <AllertErrorModal ref="errorModalOpen" message="Ma’lumotlarni o’zgartirishda xatolik yuz berdi" />
</template>

<style>
</style>