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
const openModal = () => {
  modalInstance?.show()

  setTimeout(() => {
    modalInstance?.hide()
  }, 1500)
}

defineExpose({ openModal })
</script>
<template>
    <div
        ref="modal" 
        class="modal fade" 
        tabindex="-1"
        > 
        <div class="modal-dialog" >
            <div class="modal-content rounded" style="background-color: rgb(46, 212, 122); width: 312px;">
                    <div class="container-fluid">
                        <div class="row justify-content-center align-items-center" style="color: #fff; height: 42px; ">
                            <div class="col-1 m-0 p-o">
                                <svg xmlns="http://www.w3.org/2000/svg" 
                                     width="23" 
                                     height="23" 
                                     fill="currentColor" 
                                     class="bi bi-check-circle-fill" 
                                     viewBox="0 0 16 16">
                                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-3.97-3.03a.75.75 0 0 
                                             0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 
                                             11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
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