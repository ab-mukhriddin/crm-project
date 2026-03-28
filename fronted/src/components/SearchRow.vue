<script setup>
import SearchInput from './tags/SearchInput.vue';

defineProps({
    searchName: {
        type: String,
        required: true
    },
    searchEmail: {
        type: String,
        required: true
    },
    searchPassword: {
        type: String,
        required: true
    },
    serachData: {
        type: String,
        required: true
    }
})

</script>

<template>
    <div class="row ms-3 mt-3 me-3">
        
        <div class="col-3 ps-3 pe-0">
            <SearchInput input-type="txt" :placeholder="searchName" />
        </div>
        <div class="col-3 ps-3 pe-0">
            <SearchInput input-type="txt" :placeholder="searchEmail" />
        </div>
        <div class="col-3 ps-3 pe-0">
            <SearchInput input-type="txt" :placeholder="searchPassword" />
        </div>
        <div class="col-3 ps-3 pe-0">
            <SearchInput input-type="txt" :placeholder="serachData" />
        </div>
    </div>
</template>

<style scoped>

</style>