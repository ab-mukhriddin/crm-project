import { client } from "@/plugins/axios";
import { defineStore } from "pinia";


export const useUpdateUser = defineStore('updateUser', () => {

    function updateUser(data, id){
        return new Promise((resolve, reject) => {
            client.patch(`users/update/${id}`, data)
            .then(() => {
                resolve();
            })
            .catch(() => {
                reject();
            })
        })
    }

    return { updateUser }

})