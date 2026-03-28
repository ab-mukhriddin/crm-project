<script setup>
import HeaderRow from '@/components/HeaderRow.vue';

import UserUpdateModal from '@/components/modals/Users/UserUpdateModal.vue';
import UserTableRow from '@/components/users/UserTableRow.vue';
import UsersSearchRow from '@/components/users/UsersSearchRow.vue';



</script>

<template>
    <HeaderRow text-button="Foydalanuvchi qo’shish" modal-name="userCreateModal"/>
    <UsersSearchRow/>
    <UserTableRow />
    <UserUpdateModal />
    
    
</template>

<style scoped>
    
</style>
