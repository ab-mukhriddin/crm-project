<script setup>

import CompaniesSearchRow from '@/components/companies/CompaniesSearchRow.vue';
import CompaniesTableRow from '@/components/companies/CompaniesTableRow.vue';
import HeaderRow from '@/components/HeaderRow.vue';
import DeleteModal from '@/components/modals/DeleteModal.vue';




</script>

<template>
    <HeaderRow text-button="Kompaniya qo’shish" modal-name="companyCreateModal"/>
    <CompaniesSearchRow />
    <CompaniesTableRow />
    <DeleteModal />
</template>

<style scoped>
    
</style>
