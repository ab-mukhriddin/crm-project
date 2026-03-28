import { createApp } from 'vue'
import App from './App.vue'
import "bootstrap/dist/css/bootstrap.min.css"
import "bootstrap/dist/js/bootstrap.bundle.min.js"
import "./assets/main.css"
import router from './plugins/router'
import { createPinia } from 'pinia'

createApp(App)
    .use((createPinia()))
    .use(router)
    .mount('#app')
