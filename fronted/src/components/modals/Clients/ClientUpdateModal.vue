<script setup>
import { computed, reactive, watch, ref } from 'vue';
import FormInput from '@/components/tags/FormInput.vue';
import FormSelect from '@/components/tags/FormSelect.vue';
import { useFetchCompanies } from '@/stores/comany/getCompanies.js';
import { useUpdateClient } from '@/stores/client/updateClient.js';
import AllertModal from '../AllertModal.vue';
import { useFetchClients } from '@/stores/client/getClients.js';
import AllertErrorModal from '../AllertErrorModal.vue';

const modalOpen = ref(null)
const errorModalOpen = ref(null)

const { clientData } = defineProps({
        clientData: {
            type: Object,
            required: false
        }
})


useFetchCompanies().companiesGet()
const companies = computed(() => useFetchCompanies().state.companies)


const dataClient = reactive({
    givenName: '',
    email: '',
    password: '',
    company: ''
})

watch(() => clientData, (newData) => {
    if(newData){
    dataClient.givenName = newData.givenName || ''
    dataClient.email = newData.email || ''
    dataClient.password = newData.password || ''
    const comany = companies.value.find(c => c.id === newData.companyId)
    dataClient.company =  comany?.['@id'] || ''
    }
}, { immediate: true, deep: true })

function update(){
    
    useUpdateClient().updateClient(dataClient, clientData.id)
    .then(() => {
        modalOpen.value.openModal()
        useFetchClients().getClients()
    })
    .catch(() => {
        errorModalOpen.value.openModalError()
    })
    
}

</script>
<template>
    <div class="modal fade" 
         id="clientUpdateModal" 
         data-bs-keyboard="false" 
         tabindex="-1" 
         aria-labelledby="staticBackdropLabel" 
         aria-hidden="true"
         style="background-color:">
         
        <div class="modal-dialog modal-dialog-centered" >
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title poppins-semibold" 
                        id="staticBackdropLabel"
                        style="font-size: 13px; color: #171717;">
                        Mijoz ma'lumotlarini kriting
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <FormInput v-model="dataClient.givenName" 
                               label-name="FIO*"/>
                    <FormInput v-model="dataClient.email" 
                               label-name="Email*" />
                    <FormSelect v-model="dataClient.company" 
                                label-name="Ish joyi*" />
                    <FormInput v-model="dataClient.password" 
                               label-name="Parol*" />
                </div>
                <div @click="update()" class="modal-footer">
                    <button type="button" 
                            class="btn btn-primary"
                            data-bs-dismiss="modal">
                        O'zgartirish
                    </button>
                </div>
            </div>
        </div>
    </div>
    <AllertModal ref="modalOpen" message="Ma’lumotlar muaffaqiyatli o’zgartirildi" />
    <AllertErrorModal ref="errorModalOpen" message="Ma’lumotlarni o’zgartirishda xatolik yuz berdi"/>
</template>

<style>
</style>