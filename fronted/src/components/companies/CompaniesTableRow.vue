<script setup>
    import { useFetchCompanies } from '@/stores/comany/getCompanies';
    import DeleteIcon from './../icons/DeleteIcon.vue';
    import UpdateIcon from './../icons/UpdateIcon.vue';
    import { computed, reactive } from 'vue';
    import DeleteModal from '../modals/DeleteModal.vue';
    import { ref } from 'vue';
    import { useDateForm } from '@/stores/dateForm';
import CompanyUpdateModal from '../modals/Companies/CompanyUpdateModal.vue';

    let selectedCompanyId = ref(null)
    let selectedCompany = ref({})
    const companyGetStory =useFetchCompanies()
    

    companyGetStory.companiesGet()
    const companies = computed(() => companyGetStory.state.companies)

    function openDeleteModal(id){
        selectedCompanyId.value = id
    }

    function openUpadetModal(data){
        selectedCompany.value = data
    }

    const storeDateForm = useDateForm()

</script>

<template>
    <div class="row ms-3 ps-3 mt-4 me-3">
        <table class="table shadow-sm" >
            <thead class="poppins-regular">
                <tr>
                    <td>Kompaniya nomi</td>
                    <td>Email</td>
                    <td>Parol</td>
                    <td>So’ngi faollik</td>
                    <td></td>
                    <td></td>
                </tr>
            </thead>
            <tbody>
                <tr v-for="value in companies" :key="value.id">
                    <td>
                        <td class="align-middle">
                            <img src="./../../../public/image/2.png" 
                                 class="rounded-circle" 
                                 alt="..." 
                                 style="width:30px; height:30px; object-fit:cover;">
                        </td>
                        <td class="ps-2 align-middle">
                            <span class="fontsize15px poppins-medium">
                                {{ value.name }}
                            </span>
                        </td>
                    </td>
                    <td class="align-middle">{{ value.email }}</td>
                    <td class="align-middle">{{ value.password }}</td>
                    <td class="align-middle">{{ storeDateForm.dateForm(value.updatedAt) }}</td>
                    <td class="text-center align-middle">
                        <button @click="openUpadetModal(value)"
                                type="button" 
                                class="btn border-0 p-0" 
                                data-bs-toggle="modal" 
                                data-bs-target="#companyUpdateModal">
                            <UpdateIcon />
                        </button>
                    </td>
                    <td class="text-center align-middle">
                        <button @click="openDeleteModal(value.id)"
                                type="button" 
                                class="btn border-0 p-0" 
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteModal">
                            <DeleteIcon />
                        </button>
                    </td>
                </tr>
                
            </tbody>
        </table>
        <DeleteModal :delet-id="selectedCompanyId" what-delet="company"/>
        <CompanyUpdateModal :company-date="selectedCompany" /> 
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