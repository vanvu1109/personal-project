import axios, { AxiosError } from "axios";
import { useAuth } from "@/store/auth.store";

export const publicApi = axios.create({
    baseURL: "/api",
    timeout: 10000,
    headers: {
        "Content-Type": "application/json",
    },
    withCredentials: true
})

export const privateApi = axios.create({
    baseURL: "/api",
    timeout: 10000,
    headers: {
        "Content-Type": "application/json",
    },
    withCredentials: true
})

privateApi.interceptors.response.use(
    (response) => {
        return response
    },
    (error: AxiosError) => {
        return Promise.reject(error)
    }
)
privateApi.interceptors.request.use(
    (config) => {
        const accessToken = useAuth.getState().accessToken
        if (!accessToken) {
            return Promise.reject(new Error("Không có AccessToken hợp lệ"))
        }
        config.headers.Authorization = `Bearer ${accessToken}`
        return config
    },
    (error) => {
        return Promise.reject(error)
    }
)