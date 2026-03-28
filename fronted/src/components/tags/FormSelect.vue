<script setup>
import { useFetchCompanies } from '@/stores/comany/getCompanies';
import { computed } from 'vue';

defineProps({
    labelName: {
        type: String,
        required: true
    },
    modelValue: String
})

useFetchCompanies().companiesGet()
const companies = computed(() => useFetchCompanies().state.companies)

defineEmits(['update:modelValue'])
</script>

<template>
    <label class="form-label">{{labelName}}</label>
    <select 
        class="form-select form-select mb-3"
        :value="modelValue"  
        @change="$emit('update:modelValue', $event.target.value)"
    > 
        <option v-for="value in companies" :key="value.id" :value="value['@id']">{{value.name}}</option>
    </select>
</template>

<style scoped>
    
</style>

+79930796375