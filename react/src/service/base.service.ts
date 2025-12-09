import { privateApi } from "@/config/axios"
import { type IApiMessage, type IApiOk } from "@/types"
import {type TPaginate } from "@/types"


export const baseService = {
    create: async <P, E>(payload: P, endpoint: string) : Promise<IApiOk<E>> => {
        const response = await privateApi.post(`${endpoint}`, payload)
        return response.data
    },
    
    update: async <P, E>(payload: P, endpoint: string, id: number) : Promise<IApiOk<E>> => {
        const response = await privateApi.put(`${endpoint}/${id}`, payload)
        return response.data
    },

    patch: async <P, E>(endpoint: string, id: number, payload: P) : Promise<IApiOk<E>> => {
        const response = await privateApi.patch(`${endpoint}/${id}`, payload)
        return response.data
    },

    bulkPatch: async <P>(endpoint: string, payload: P) : Promise<IApiMessage> => {
        const response = await privateApi.patch(`${endpoint}`, {'data': payload})   
        return response.data
    },

    paginate: async<T>(endpoint: string): Promise<IApiOk<TPaginate<T> | T[]>> => {
        const response = await privateApi.get(`${endpoint}`)
        return response.data
    } ,
   show: async<T>(endpoint: string, id: number): Promise<IApiOk<T>> => {
        const response = await privateApi.get(`${endpoint}/${id}`)
        return response.data
    } ,
    
    bulkDelete: async (endpoint: string, ids: number[]) : Promise<IApiMessage> => {
        const response = await privateApi.post(`${endpoint}`, {
            'ids': ids,
            _method: 'DELETE'
        })
        return response.data
    },

    delete: async (endpoint: string, id: number) : Promise<IApiMessage> => {
        const response = await privateApi.delete(`${endpoint}/${id}`)
        return response.data
    },
    

}
