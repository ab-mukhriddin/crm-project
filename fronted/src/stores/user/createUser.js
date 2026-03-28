import { client } from "@/plugins/axios";
import { defineStore } from "pinia";
import { reactive } from "vue";
import { useFetchUsers } from "./getUsers";
//import { useFetchUsers } from "./getUsers";


export const useCreateUser = defineStore('createUser', () => {

    function userCreate(data){
        return new Promise((resolve, reject) => {
            client.post('users/create', data)
            .then(() => {
                //useFetchUsers().usersGet()
                resolve();
            })
            .catch(() => {
                reject();
            })
        })
    }
    return { userCreate }
})