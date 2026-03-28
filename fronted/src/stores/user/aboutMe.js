import { client } from "@/plugins/axios";
import { defineStore } from "pinia";
import { reactive } from "vue";

export const useAboutMe = defineStore('aboutMe', () => {

    const state = reactive({
        user: {}
    })

    function aboutMe(){
        return new Promise((resolve, reject) => {
            client.get('/users/me')
            .then((res) => {
                state.user = res.data
                resolve();
            })
            .catch(() => {
                reject();
            })
        })
    }
    return {aboutMe, state}
})