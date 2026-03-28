<script setup>
import UsersIcon from './icons/UsersIcon.vue';
import ClientsIcon from './icons/ClientsIcon.vue';
import CompaniesIcon from './icons/CompaniesIcon.vue';
import SettingsIcon from './icons/SettingsIcon.vue';
import MenuIcon from './icons/MenuIcon.vue';
import { computed, ref } from 'vue';
import { useAboutMe } from '@/stores/user/aboutMe.js';
import SettingsModal from './modals/SettingsModal.vue';

const isCollapsed = ref(localStorage.getItem('sidebarCollapsed') === 'true')

useAboutMe().aboutMe()
const iAm = computed(() => useAboutMe().state.user)


const toggleMenu = () => {
  isCollapsed.value = !isCollapsed.value
  localStorage.setItem('sidebarCollapsed', isCollapsed.value)
}
</script>

<template>
    <div class="sidebar d-flex flex-column vh-100"
         :class="{ collapsed: !isCollapsed }" 
         style="background-color: #fff;">
                <div class="navbar-brand border-bottom py-3"
                     :class="!isCollapsed ? 'text-center' : 'ps-5'">
                    <span v-if="isCollapsed" class="text-primary fontsize18px">Kadirov</span> 
                    <span class="text-primary fontsize18px"> Inc</span>
                </div>

                <!-- Foydalanuvchi kartasi -->
                <div class="d-flex align-items-center my-5"
                    :class="!isCollapsed ? 'justify-content-center' : 'justify-content-start ps-5'">
                        <img src="./../../public/image/1.png" 
                         class="rounded-circle" 
                         alt="..." 
                         style="width:46px; height:46px; object-fit:cover;">
                    <div v-if="isCollapsed" class="ms-3">
                        <div class="">
                        <span class="d-inline-block text-truncate fontsize14px poppins-medium" style="max-width: 130px;">
                            {{iAm.givenName}}
                        </span>
                        </div>
                        <div>
                                
                        <span class="d-inline-block text-truncate text-muted fontsize11px" style="max-width: 130px;"> 
                            {{iAm.email}}
                        </span>
                        </div>
                    </div>
                </div>
                <!-- Navigatsiya -->
                <ul class="navbar-nav fontsize13px"
                    :class="!isCollapsed ? 'px-0' : 'ps-5'">
                    <li class="nav-item">
                        <router-link to="/users" class="nav-link d-flex align-items-center"
                                    :class="!isCollapsed ? 'justify-content-center' : 'justify-content-start'">
                            <UsersIcon />
                            <span v-if="isCollapsed" class="ms-2">Foydalanuvchilar</span> 
                        </router-link>
                    </li>
                    <li>
                        <router-link to="/companies" class="nav-link d-flex align-items-center"
                                    :class="!isCollapsed ? 'justify-content-center' : 'justify-content-start'">
                            <CompaniesIcon />
                            <span v-if="isCollapsed" class="ms-2">Kompaniyalar</span> 
                        </router-link>
                    </li>
                    <li class="">
                        <router-link to="/clients" class="nav-link d-flex align-items-center"
                                    :class="!isCollapsed ? 'justify-content-center' : 'justify-content-start'">
                            <ClientsIcon />
                            <span v-if="isCollapsed" class="ms-2">Mijozlar</span>
                        </router-link>
                    </li>
                    <li class=""> 
                        <a href=""
                           class="nav-link d-flex align-items-center" 
                           :class="!isCollapsed ? 'justify-content-center' : 'justify-content-start'"
                           data-bs-toggle="modal" 
                           data-bs-target="#settingsModal"
                            >
                            <SettingsIcon />
                            <span v-if="isCollapsed" class="ms-2">Sozlamalar</span> 
                        </a>
                    </li>
                </ul>

                <!-- Menyu ochish yopish-->
                <div class="mt-auto pb-4"
                     :class="!isCollapsed ? 'px-0' : 'ps-5'">
                    
                        <a href="" class="nav-link d-flex align-items-center"
                                   :class="!isCollapsed ? 'justify-content-center active' : 'justify-content-start'"
                        @click.prevent="toggleMenu">
                        <MenuIcon />
                        <span v-if="isCollapsed" class="ms-2 fontsize11px">Menyuni yopish</span> 
                    </a> 
                    
                </div>
                 
            </div>
    <SettingsModal />
</template>

<style scoped>

</style>