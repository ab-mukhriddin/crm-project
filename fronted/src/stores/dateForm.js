import { defineStore } from "pinia";

export const useDateForm = defineStore('dateForm', () => {

    function dateForm(data){
        const updated = new Date(data)
        const nowDate = new Date()
        const months = [
            'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
            'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
        ]
        if (updated.getFullYear() < nowDate.getFullYear() || 
            updated.getMonth() < nowDate.getMonth() || 
            updated.getDate() < nowDate.getDate()){
            const d = updated.getDate()
            const m = updated.getMonth()
            const y = updated.getFullYear()
            return `${months[m]} ${d}, ${y}`
        }
        const diffMs = nowDate - updated
        
        const diffHours = Math.floor(diffMs/3600000)
        if(diffHours > 0){
            
            return `${diffHours} soat oldin`
        }

        const diffMinutes = Math.floor(diffMs / (1000 * 60))
        if(diffMinutes > 0){ 
            return `${diffMinutes} minut oldin`
        }

        const diffSeconds = Math.floor(diffMs / 1000)
        return `${diffSeconds} soniya oldin`
    }

    return {dateForm}
})