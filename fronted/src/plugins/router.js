
import { defineAsyncComponent } from "vue";
import { createRouter, createWebHistory } from "vue-router";

const routes = [
    {
        path: '/users',
        component: () => import('@/pages/UsersPage.vue'),
        meta: {
            layout: defineAsyncComponent(() => import('@/layouts/DefaultLayout.vue'))
        }
    },
    {
        path: '/clients',
        component: () => import('@/pages/ClientsPage.vue'),
        meta: {
            layout: defineAsyncComponent(() => import('@/layouts/DefaultLayout.vue'))
        }
    },
    {
        path: '/companies',
        component: () => import('@/pages/CompaniesPage.vue'),
        meta: {
            layout: defineAsyncComponent(() => import('@/layouts/DefaultLayout.vue'))
        }
    },
    {
        path: '/login',
        component: () => import('@/pages/LoginPage.vue'),
        meta: {
            layout: defineAsyncComponent(() => import('@/layouts/BlankLayout.vue'))
        }
    }
]

export default createRouter({
    history: createWebHistory(),
    routes,
    linkActiveClass: 'active'
})