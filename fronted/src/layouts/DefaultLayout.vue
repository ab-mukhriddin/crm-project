<script setup>
import SaidbarRow from '@/components/SaidbarRow.vue';

</script>

<template>
    <div class="container-fluifd bg-light">
        <div class="d-flex">
            <div class="sidebar-wrapper">
            <SaidbarRow />
            </div>
            <div class="content flex-grow-1">
                <router-view/>
            </div>
        </div>
    </div>
</template>
    
<style scoped>


/* Фиксированный сайдбар - всегда виден */
.sidebar-wrapper {
    flex-shrink: 0;
    height: 100vh;
    position: sticky;
    top: 0;
    left: 0;
    box-shadow: 2px 0 5px rgba(0,0,0,0.1);
    overflow-y: auto;
}


.content {
    height: 100vh;
    overflow-y: auto;
}


</style>