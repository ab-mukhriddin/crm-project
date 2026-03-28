<script setup>
import HeaderRow from '@/components/HeaderRow.vue';
import ClientsSearchRow from '@/components/clients/ClientsSearchRow.vue';

import ClientsTableRow from '@/components/clients/ClientsTableRow.vue';
import DeleteModal from '@/components/modals/DeleteModal.vue';



</script>

<template>
    <HeaderRow text-button="Mijozlar qo’shish" modal-name="clientCreateModal"/>
    <ClientsSearchRow />
    <ClientsTableRow />
    <DeleteModal />
</template>

<style scoped>
    
</style>
