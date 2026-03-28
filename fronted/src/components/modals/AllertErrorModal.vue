<script setup>
import { Modal } from 'bootstrap';
import { ref, onMounted } from 'vue'
defineProps({
    message: String
})

const modal = ref(null)
let modalInstance = null

onMounted(() => {
  if (modal.value) {
    modalInstance = new Modal(modal.value)
  }


})
const openModalError = () => {
  modalInstance?.show()

  setTimeout(() => {
    modalInstance?.hide()
  }, 1500)
}

defineExpose({ openModalError })
</script>
<template>
    <div
        ref="modal" 
        class="modal fade" 
        tabindex="-1"
        > 
        <div class="modal-dialog" >
            <div class="modal-content rounded bg-danger" style="width: 400px;">
                    <div class="container-fluid">
                        <div class="row justify-content-center align-items-center" style="color: #fff; height: 42px; ">
                            <div class="col-1 m-0">
                                <svg 
                                    xmlns="http://www.w3.org/2000/svg" 
                                    width="23" 
                                    height="23" 
                                    fill="currentColor" 
                                    class="bi bi-exclamation-circle" 
                                    viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                                    <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0M7.1 4.995a.905.905 0 1 1 1.8 
                                             0l-.35 3.507a.552.552 0 0 1-1.1 0z"/>
                                </svg>
                                    </div><div class="col-11 ps-4">
                                <span class="poppins-regular" style="font-size: 13px;">{{message}}</span>
                            </div>
                        </div>
                    </div> 
            </div>
        </div>
    </div>
</template>