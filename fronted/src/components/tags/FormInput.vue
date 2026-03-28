<script setup>
    defineProps({
        labelName: {
            type: String,
            required: true
        },
        inputName: {
            type: String,
            default: ""
        },
        inputType: {
            type: String,
            default: 'text'
        },
        modelValue: String
    })

    defineEmits(['update:modelValue'])
</script>

<template>
    <label class="form-label">{{labelName}}</label>
    <input :value="modelValue" 
           @input="$emit('update:modelValue', $event.target.value)" 
           :type="inputType" 
           class="form-control mb-3" 
           :placeholder="inputName">
</template>

<style>

</style>