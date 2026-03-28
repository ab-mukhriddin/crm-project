<script setup>
import { reactive, ref } from 'vue';
import FormInput from '../../tags/FormInput.vue';
import { useCreateCompany } from '@/stores/comany/createCompany.js';
import AllertModal from '../AllertModal.vue';
import AllertErrorModal from '../AllertErrorModal.vue';
import { useFetchCompanies } from '@/stores/comany/getCompanies.js';


const modalOpen = ref(null)
const errorModalOpen = ref(null)
const companiesStore = useFetchCompanies()

let company = reactive({
    name: "",
    email: "",
    password: ""
})

function create(){
    useCreateCompany().companyCreate(company)
    .then(() => {
        company.name = ""
        company.email = ""
        company.password = ""
        companiesStore.companiesGet()
        modalOpen.value.openModal()
    })
    .catch(() => {
        errorModalOpen.value.openModalError()
    })
}

</script>
<template>
    <div class="modal fade" 
         id="companyCreateModal" 
         data-bs-keyboard="false" 
         tabindex="-1" 
         aria-labelledby="staticBackdropLabel" 
         aria-hidden="true"
         style="background-color:">
         
        <div class="modal-dialog modal-dialog-centered" >
            <div class="modal-content">
                <div class="modal-header">
                    <h1 
                        class="modal-title poppins-semibold" 
                        id="staticBackdropLabel"
                        style="font-size: 13px; color: #171717;"
                        >
                        Kompaniya ma'lumotlarini kriting
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <FormInput v-model="company.name" 
                               label-name="Kompaniya nomi*"/>
                    <FormInput v-model="company.email" 
                               label-name="Email*"/>
                    <FormInput v-model="company.password" 
                               label-name="Parol*"/>
                </div>
                <div @click="create()" class="modal-footer">
                    <button 
                        type="button" 
                        class="btn btn-primary"
                        data-bs-dismiss="modal" 
                        aria-label="Close"
                        >
                        Qo’shish
                    </button>
                </div>
            </div>
        </div>
    </div>
    <AllertModal ref="modalOpen" message="Kompaniya muaffaqiyatli qo'shildi" />
    <AllertErrorModal ref="errorModalOpen" message="Kompaniya qo'shishda xatolik yuz berdi" />
</template>

<style>
</style>