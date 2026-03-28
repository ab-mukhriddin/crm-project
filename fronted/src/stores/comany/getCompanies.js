import { client } from "@/plugins/axios";
import { defineStore } from "pinia";
import { reactive } from "vue";


export const useFetchCompanies = defineStore('fetchcompanies', () => {

    const state = reactive({
        companies: [],
        count: 0
    })

    function companiesGet(url = ''){
        return new Promise((resolve, reject) => {
            client.get(`companies${url}`)
            .then((res) => {
                state.companies = res.data.member;
                state.count = res.data.totalItems;
                resolve();
            })
            .catch(() => {
                reject();
            })

        })
    }

    return {companiesGet, state}

})