import { client } from "@/plugins/axios";
import { defineStore } from "pinia";

export const useCreateCompany = defineStore('createCompany', () => {

    function companyCreate(data){
        return new Promise((resolve, reject) => {
            client.post('companies', data)
            .then(() => {
                resolve();
            })
            .catch(() => {
                reject();
            })
        })
    }
    return {companyCreate}
})