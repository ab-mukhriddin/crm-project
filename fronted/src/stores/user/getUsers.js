import { client } from "@/plugins/axios";
import { defineStore } from "pinia";
import { reactive } from "vue";


export const useFetchUsers = defineStore('fetchUsers', () => {

    const state = reactive({
        users: [],
        count: 0
    })

    function usersGet(url = ''){
        return new Promise((resolve, reject) => {
            client.get(`users${url}`)
            .then((res) => {
                state.users = res.data.member;
                state.count = res.data.totalItems;
                resolve();
            })
            .catch((err) => {
                reject();
            })
        })
    }

    return {usersGet, state}

})