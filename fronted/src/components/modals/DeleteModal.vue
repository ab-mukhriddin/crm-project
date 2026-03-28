<script setup>
import { useDeleteClient } from '@/stores/client/deleteClient.js';
import { useDeleteCompany } from '@/stores/comany/deleteCompany.js';
import { useDeleteUser } from '@/stores/user/deleteUser.js';
import AllertModal from './AllertModal.vue';
import { ref } from 'vue';
import { useFetchUsers } from '@/stores/user/getUsers.js';
import { useFetchClients } from '@/stores/client/getClients.js';
import { useFetchCompanies } from '@/stores/comany/getCompanies.js';
import AllertErrorModal from './AllertErrorModal.vue';

const modalOpen = ref(null)
const errorModalOpen = ref(null)
const {deletId, whatDelet} = defineProps({
    deletId: Number,
    whatDelet: String
})

function delet(){
    if(whatDelet == "user"){
        useDeleteUser().deleteUser(deletId)
        .then(() => {
            modalOpen.value.openModal()
            useFetchUsers().usersGet()
        })
        .catch(() => {
            errorModalOpen.value.openModalError()
        })
    }
    else if(whatDelet == "company"){
        useDeleteCompany().deleteCompany(deletId)
        .then(() => {
            modalOpen.value.openModal()
            useFetchCompanies().companiesGet()
            
        })
        .catch(() => {
            errorModalOpen.value.openModalError()
        })
    }
    else if(whatDelet == "client"){
        useDeleteClient().deleteClient(deletId)
        .then(() => {
            modalOpen.value.openModal()
            useFetchClients().getClients()
        })
        .catch(() => {
            errorModalOpen.value.openModalError()
        })
    }
}
    
</script>

<template>
    <div class="modal fade" 
         id="deleteModal"  
         tabindex="-1" 
         aria-hidden="true"> 
        <div class="modal-dialog" >
            <div class="modal-content rounded-0">
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12 col-sm-6">
                                <span class="poppins-regular" style="font-size: 15px;">Rostan ham o’chirilsinmi ?</span>
                            </div>
                            <div class="col-6 col-sm-3">
                                <button @click="delet()"
                                        data-bs-dismiss="modal" 
                                        aria-label="Close"
                                        type="button" 
                                        class="btn rounded-0 p-0" 
                                        style="background-color: rgb(46, 212, 122); 
                                               color: #fff;
                                               width: 94px;
                                               height: 30px;
                                               font-size: 15px;">
                                    <span>Ha</span>
                                </button>
                            </div>
                            <div class="col-6 col-md-3">
                                <button  type="button" 
                                         class="btn rounded-0 p-0" 
                                         data-bs-dismiss="modal" 
                                         aria-label="Close"
                                         style="background-color: red; 
                                                color: #fff;
                                                width: 94px;
                                                height: 30px;
                                                font-size: 15px;">
                                    <span class="align-items-start">Yo’q</span>
                                </button>
                            </div>
                        </div>
                    </div> 
                </div>
            </div>
        </div>
    </div>
    <AllertModal ref="modalOpen" message="Ma’lumotlar muaffaqiyatli o'chirildi" />
    <AllertErrorModal ref="errorModalOpen" message="Ma’lumotlarni o'chirishda xatolik yuxz berdi" />
</template>

<style scoped>

</style>