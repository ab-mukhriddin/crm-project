<script setup>
import UserCreateModal from './modals/Users/UserCreateModal.vue';
import CompanyCreateModal from './modals/Companies/CompanyCreateModal.vue';
import ClientCreateModal from './modals/Clients/ClientCreateModal.vue';


const { modalName, textButton } = defineProps({
    textButton: {
        type: String,
        required: true
    },
    modalName: String

})


</script>

<template>
    <div class="row m-0">
        <div class="d-flex justify-content-end ms-4 pe-4" style="background-color: #fff;">
            <button type="button" class="btn btn-primary m-3 poppins-regular" 
                    data-bs-toggle="modal" 
                    :data-bs-target="'#' + modalName">
                <span style="font-size: 13px;">{{ textButton }}</span>
            </button>
        </div>
        <UserCreateModal v-if="modalName == 'userCreateModal'"/>
        <CompanyCreateModal v-else-if="modalName == 'companyCreateModal'"/>
        <ClientCreateModal v-else-if="modalName == 'clientCreateModal'" />
    </div>
</template>

<style>

</style>