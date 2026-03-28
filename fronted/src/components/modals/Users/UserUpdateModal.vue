<script setup>
import { reactive, ref, watch } from 'vue';
import FormInput from '../../tags/FormInput.vue';
import { useUpdateUser } from '@/stores/user/updateUser.js';
import AllertModal from '../AllertModal.vue';
import { useFetchUsers } from '@/stores/user/getUsers';
import AllertErrorModal from '../AllertErrorModal.vue';

const modalOpen = ref(null)
const errorModalOpen = ref(null)
const usersStore = useFetchUsers()

const user = reactive({
    givenName: '',
    email: '',
    password: '',
})

const { userData } = defineProps({
                    userData: {
                    type: Object,
                    }
                })

watch(() => userData, (newUser) => {
    if (newUser) {
        user.givenName = newUser.givenName || ''
        user.email = newUser.email || ''
        user.password = newUser.password || ''
    }
}, { immediate: true, deep: true })

function update(){
    useUpdateUser().updateUser(user, userData.id)
    .then(() => {
        usersStore.usersGet()
        modalOpen.value.openModal()
    })
    .catch(() => {
        errorModalOpen.value.openModalError()
    })
}


</script>
<template>
    <div class="modal fade" 
         id="userUpdateModal" 
         data-bs-keyboard="false" 
         tabindex="-1" 
         style="background-color:">
         
        <div class="modal-dialog modal-dialog-centered" >
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title poppins-semibold"
                        style="font-size: 13px; color: #171717;">Foydalanuvchining ma'lumotlarini kriting</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <FormInput v-model="user.givenName" 
                               label-name="Ism*" />
                    <FormInput v-model="user.email"  
                               label-name="Email*" />
                    <FormInput v-model="user.password" 
                               label-name="Parol*" />
                </div>
                <div @click="update()" class="modal-footer">
                    <button type="button" 
                            class="btn btn-primary"
                            data-bs-dismiss="modal" 
                            aria-label="Close">O'zgartirish</button>
                </div>
            </div>
        </div>
    </div>
    <AllertModal ref="modalOpen" message="Ma’lumotlat muaffaqiyatli o’zgartirildi" />
    <AllertErrorModal ref="errorModalOpen" message="Ma’lumotlarni o’zgartirishda xatolik yuz berdi" />
</template>

<style>
</style>