<script setup>
import { reactive, ref } from 'vue';
import FormInput from '@/components/tags/FormInput.vue';
import FormSelect from '@/components/tags/FormSelect.vue';
import { useCreateClient } from '@/stores/client/createClient';
import AllertModal from '../AllertModal.vue';
import { useFetchClients } from '@/stores/client/getClients.js';
import AllertErrorModal from '../AllertErrorModal.vue';

const modalOpen = ref(null)
const errorModalOpen = ref(null)
const clientsStore = useFetchClients()

let client = reactive({
    givenName: "",
    email: "",
    password: "",
    company: ""
})

function create(){
    useCreateClient().createClient(client)
    .then(() => {
        client.givenName = ""
        client.email = ""
        client.password = ""
        client.company =""
        clientsStore.getClients()
        modalOpen.value.openModal()
    })
    .catch(() =>{
        errorModalOpen.value.openModalError()
    })
    

}

</script>
<template>
    <div class="modal fade" 
         id="clientCreateModal" 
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
                        Mijoz ma'lumotlarini kriting
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <FormInput v-model="client.givenName" 
                               label-name="FISH*"/>
                    <FormInput v-model="client.email" 
                               label-name="Email*" />
                    <FormSelect v-model="client.company" 
                               label-name="Ish joyi*" />
                    <FormInput v-model="client.password" 
                               label-name="Parol*" />
                </div>
                <div @click="create()" class="modal-footer">
                    <button type="button" 
                            class="btn btn-primary"
                            data-bs-dismiss="modal" 
                            aria-label="Close">
                        Qo’shish
                    </button>
                </div>
            </div>
        </div>
    </div>
    <AllertModal ref="modalOpen" message="Mijoz muaffaqiyatli qo'shildi" />
    <AllertErrorModal ref="errorModalOpen" message="Mijoz yaratishda xatolik bo'ldi qayta urinib ko'ring" />
</template>

<style>
</style>