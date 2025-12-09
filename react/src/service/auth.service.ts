import type { TLoginRequest } from "@/components/login-form"
import { publicApi } from "@/config/axios"
import type {IApiOk, TLoginReponse} from "@/types"

const enpoint = '/v1'
export const authService = {
    login: async (credentials: TLoginRequest) : Promise<IApiOk<TLoginReponse>> => {
         const response = await publicApi.post(`${enpoint}/authenticate`, credentials)
         return response.data
        }
    }   
