<script setup>
import { useFetchUsers } from '@/stores/user/getUsers';
import DeleteIcon from './../icons/DeleteIcon.vue';
import UpdateIcon from './../icons/UpdateIcon.vue';
import { computed } from 'vue';
import DeleteModal from '../modals/DeleteModal.vue';
import { ref } from 'vue';
import { useDateForm } from '@/stores/dateForm';
import UserUpdateModal from '../modals/Users/UserUpdateModal.vue';


    const storeFormDate = useDateForm()

    const selectedUserId = ref(null)

    const selectedUser = ref({})

    const storeFetchUsers = useFetchUsers()
    storeFetchUsers.usersGet()
    const users = computed(() => storeFetchUsers.state.users)

    function openDeleteModal(id){
        selectedUserId.value = id
    }

    function openUpdateModal(data){
        selectedUser.value = data
    }
  
</script>

<template>
    <div class="row ms-3 ps-3 mt-4 me-3">
        <table class="table shadow-sm" >
            <thead class="poppins-regular">
                <tr>
                    <td >Foydalanuvchilar</td>
                    <td>Email</td>
                    <td>Parol</td>
                    <td>So’ngi faollik</td>
                    <td></td>
                    <td></td>
                </tr>
            </thead>
            <tbody>
                <tr v-for="value in users" :key="value.id">
                    <td>
                        <td class="align-middle">
                            <img src="./../../../public/image/1.png" 
                                class="rounded-circle" 
                                alt="..." 
                                style="width:30px; height:30px; object-fit:cover;">
                        </td>
                        <td class="ps-2 align-middle">
                            <span class=" fontsize15px poppins-medium">
                                {{value.givenName}}
                            </span>
                        </td>
                    </td>
                    <td class="align-middle">{{value.email}}</td>
                    <td class="align-middle">{{value.password}}</td>
                    <td class="align-middle">{{storeFormDate.dateForm(value.updatedAt)}}</td>
                    <td class="text-center align-middle">
                        <button @click="openUpdateModal(value)"
                                type="button" 
                                class="btn border-0 p-0" 
                                data-bs-toggle="modal" 
                                data-bs-target="#userUpdateModal">
                            <UpdateIcon />
                        </button>
                    </td>
                    <td class="text-center align-middle">
                        <button @click="openDeleteModal(value.id)"
                                type="button" 
                                class="btn border-0 p-0" 
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteModal"
                                :key="value.id">
                            <DeleteIcon />
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
        <DeleteModal :delet-id="selectedUserId" what-delet="user"/>
        <UserUpdateModal :user-data="selectedUser"/>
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