import { client } from "@/plugins/axios";
import { defineStore } from "pinia";
//import { useFetchUsers } from "./getUsers";



export const useDeleteUser = defineStore('deleteUser', () => {

    function deleteUser(id){
        return new Promise((resolve, reject) => {
            client.delete(`users/${id}`)
            .then(()=>{
                //useFetchUsers().usersGet()
                resolve();
            })
            .catch(() => {
                reject();
            })

        })
    }
    return {deleteUser}
})