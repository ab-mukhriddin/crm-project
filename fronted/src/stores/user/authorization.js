import { client } from "@/plugins/axios";
import { defineStore } from "pinia";


export const useAuthorization = defineStore('authorization', () => {
    
    function userAuth(data){
        return new Promise((resolve, reject) => {
            client.post('users/auth', data)
            .then((res) => {
                localStorage.setItem('token', res.data.token)
                resolve();
            })
            .catch(() => {
                reject();
            })
        })
    }

    function getout(){
        localStorage.removeItem('token')
        localStorage.removeItem('sidebarCollapsed')
    }

    return {userAuth, getout}
})