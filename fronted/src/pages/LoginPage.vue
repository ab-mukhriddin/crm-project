<script setup>
import FormButton from '@/components/tags/FormButton.vue';
import FormInput from '@/components/tags/FormInput.vue';
import { useAuthorization } from '@/stores/user/authorization.js';
import { reactive, ref } from 'vue';
import { useRouter } from 'vue-router';

const isLoading = ref(false)


const authorization = reactive({
    email: "",
    password: ""
})

const router = useRouter()

function auth(){
    isLoading.value = true
    useAuthorization().userAuth(authorization)
    .then(()=>{
        router.push('/users')
    })
    .catch(() => {
        isLoading.value = false
    })
}
</script>

<template>
    <div class="row vh-100 justify-content-center align-items-center">
        <div class="col-12 col-sm-8 col-md-6 col-lg-4 border shadow-lg">
            <h3 class="text-center text-primary mt-3">Kirish</h3>
            <form>
                <FormInput v-model="authorization.email" 
                           input-type="email" 
                           input-name="user@example.com" 
                           label-name="Email" />
                <FormInput v-model="authorization.password" 
                           input-type="password" 
                           input-name="***************" 
                           label-name="Parol" />
                <div class="text-center mb-3">
                    <FormButton @click="auth()" text-in-button="Kirish" :loading="isLoading" />
                </div>
            </form>
        </div>
    </div>
</template>

<style scoped>

</style>