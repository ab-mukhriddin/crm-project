<script setup>
defineProps({
    textInButton: {
        type: String,
        required: true,
    },
    loading: {
        type: Boolean,
        default: false, 
    }
})
</script>

<template>
    <button type="button" class="btn btn-primary" style="min-width: 25%;">
        <span>{{ textInButton }}</span>
        <span v-if="loading" class="spinner-border spinner-border-sm text-light"></span>
    </button>
</template>

<style scoped>

</style>