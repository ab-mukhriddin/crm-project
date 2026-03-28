import axios from "axios";

axios.interceptors.request.use((config) => {

    const token = localStorage.getItem('token')

    if(token){
        config.headers.Authorization = 'Bearer ' + token;
    }

    config.headers['Content-Type'] = 'application/ld+json';

    if(config.method.toLowerCase() === 'patch') {
        config.headers['Content-Type'] = 'application/merge-patch+json';
    }

    config.baseURL = import.meta.env.VITE_API_DOMEN +'/api/';
    return config;
})


axios.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response && error.response.status === 401) {
            localStorage.removeItem('token');
            window.location.href = '/login';
        }
        return Promise.reject(error);
    }
);

export {axios as client}

