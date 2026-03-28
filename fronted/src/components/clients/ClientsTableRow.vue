<script setup>
import { computed, ref } from 'vue';
import DeleteIcon from './../icons/DeleteIcon.vue';
import UpdateIcon from './../icons/UpdateIcon.vue';
import { useFetchClients } from '@/stores/client/getClients.js';
import DeleteModal from '../modals/DeleteModal.vue';
import { useDateForm } from '@/stores/dateForm.js';
import ClientUpdateModal from '../modals/Clients/ClientUpdateModal.vue';

    const storeFormDate = useDateForm()
    const selectedIdClient = ref(null)
    const selectedClient = ref({})
    useFetchClients().getClients()
    const clients = computed(() => useFetchClients().state.clients)

    function openDeleteModal(id){
        selectedIdClient.value = id
    }

    function openUpdateModal(data){
        selectedClient.value = data
    }

</script>

<template>
    <div class="row ms-3 ps-3 mt-4 me-3">
        <table class="table shadow-sm" >
            <thead class="poppins-regular">
                <tr>
                    <td>Foydalanuvchilar</td>
                    <td>Email</td>
                    <td>Parol</td>
                    <td>Ishlash joyi</td>
                    <td>So’ngi faollik</td>
                    <td></td>
                    <td></td>
                </tr>
            </thead>
            <tbody>
                <tr v-for="value in clients" :key="value.id">
                    <td>
                        <td class="align-middle">
                            <img src="./../../../public/image/3.jpg" 
                                class="rounded-circle" 
                                alt="..." 
                                style="width:30px; height:30px; object-fit:cover;">
                        </td>
                        <td class="align-middle ps-2">
                            <span class="fontsize15px poppins-medium">
                                {{value.givenName}}
                            </span>
                        </td>
                    </td>
                    <td class="align-middle"> {{ value.email }} </td>
                    <td class="align-middle"> {{ value.password }} </td>
                    <td class="align-middle"> {{ value.companyName }} </td>
                    <td class="align-middle"> {{storeFormDate.dateForm(value.updatedAt)}} </td>
                    <td class="text-center align-middle">
                        <button @click="openUpdateModal(value)"
                                type="button" 
                                class="btn border-0 p-0" 
                                data-bs-toggle="modal" 
                                data-bs-target="#clientUpdateModal">
                            <UpdateIcon />
                        </button>
                    </td>
                    <td class="text-center align-middle">
                        <button @click="openDeleteModal(value.id)" 
                                type="button" class="btn border-0 p-0" 
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteModal">
                            <DeleteIcon />
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
        <DeleteModal what-delet="client" :delet-id="selectedIdClient" />
        <ClientUpdateModal :client-data="selectedClient" />
    </div>
</template>

<style scoped>
thead td{
    font-size: 13px;
    color: #334D6E;
}
tbody td{
    font-size: 13px;
    color: #707683;
}
</style>