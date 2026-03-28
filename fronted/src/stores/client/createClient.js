import { client } from "@/plugins/axios";
import { defineStore } from "pinia";


export const useCreateClient = defineStore('createClient', () => {

    function createClient(data){
        return new Promise((resolve, reject) => {
            client.post('clients', data)
            .then(() => {
                resolve();
            })
            .catch(() => {
                reject();
            })
        })
    }

    return {createClient}
})