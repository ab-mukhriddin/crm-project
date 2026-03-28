import { client } from "@/plugins/axios";
import { defineStore } from "pinia";

export const useUpdateCompany = defineStore('updateCompany', () => {


    function updateCompany(company, id){

        return new Promise((resolve, reject) => {
            client.patch(`companies/update/${id}`, company)
            .then(()=>{
                resolve();
                console.log('Good')
            })
            .catch(()=>{
                reject();
                console.log('Not')
            })
        })
    }

    return { updateCompany }
})