import { client } from "@/plugins/axios";
import { defineStore } from "pinia";

export const useUpdateClient = defineStore('updateClient', () => {

    function updateClient(data, id){
        return new Promise((resolve, reject) => {
            client.patch(`clients/update/${id}`, data)
            .then(() => {
                resolve();
            })
            .catch(() => {
                reject();
            })
        })
    }

    return { updateClient }

})