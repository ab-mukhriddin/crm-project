import { client } from "@/plugins/axios";
import { defineStore } from "pinia";
import { reactive } from "vue";


export const useFetchClients = defineStore('fetchClients', () => {

    const state = reactive({
        clients: [],
        count: 0
    })
    
    function getClients(url = ''){
        return new Promise((resolve, rejecr) => {
            client.get(`clients${url}`)
            .then((res) => {
                state.clients = res.data.member;
                state.count = res.data.totalItems;
                resolve();
            })
            .catch(() => {
                rejecr();
            })
        })
    }

    return {getClients, state}
})