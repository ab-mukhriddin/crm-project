import { client } from "@/plugins/axios";
import { defineStore } from "pinia";

export const useDeleteClient = defineStore('deleteClient', () => {

    function deleteClient(id){
        return new Promise((resolve, reject) => {
            client.delete(`clients/${id}`)
            .then(()=>{
                resolve();
            })
            .catch(() => {
                reject();
            })
        })
    }

    return {deleteClient}

})