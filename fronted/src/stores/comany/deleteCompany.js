import { client } from "@/plugins/axios";
import { defineStore } from "pinia";


export const useDeleteCompany = defineStore('deleteCompany', () => {

    function deleteCompany(id){
        return new Promise((resolve, reject) => {
            client.delete(`companies/${id}`)
            .then(() => {
                resolve();
            })
            .catch(() => {
                reject();
            })
            
        })
    }

    return {deleteCompany}
})