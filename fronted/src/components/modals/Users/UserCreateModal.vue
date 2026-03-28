<script setup>
import { ref, reactive} from 'vue';
import FormInput from '../../tags/FormInput.vue';
import { useCreateUser } from '@/stores/user/createUser.js';
import AllertModal from '../AllertModal.vue';
import AllertErrorModal from '../AllertErrorModal.vue';
import { useFetchUsers } from '@/stores/user/getUsers.js';

const modalOpen = ref(null)
const errorModalOpen = ref(null)
const usersStore = useFetchUsers()

let user = reactive({
    givenName: "",
    email: "",
    password: ""
})

function create(){
    useCreateUser().userCreate(user)
    .then(()=>{
        user.givenName = "",
        user.email = "",
        user.password = ""
        usersStore.usersGet()
        modalOpen.value.openModal()
    })
    .catch(()=> {
        errorModalOpen.value.openModalError()
    })
}

</script>
<template>
    <div class="modal fade" 
         id="userCreateModal" 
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
                        Foydalanuvchi ma’lumotlarini kriting
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <FormInput v-model="user.givenName" 
                               label-name="FISH*"/>
                    <FormInput v-model="user.email" 
                               label-name="Email*"/>
                    <FormInput v-model="user.password" 
                               label-name="Parol*"/>
                </div>
                <div @click="create()" class="modal-footer">
                    <button 
                        type="button" 
                        class="btn btn-primary"
                        data-bs-dismiss="modal" 
                        aria-label="Close"
                        >
                        Qo’shish
                    </button>
                </div>
            </div>
        </div>
    </div>
    <AllertModal ref="modalOpen" message="Foydalanuvchi muaffaqiyatli qo'shildi" />
    <AllertErrorModal ref="errorModalOpen" message="Foydalanuvchi qo'shishda xatolik yuz berdi" />
</template>

<style>
</style>