
import useApi from "./use-api";
import { useParams } from "react-router";
import { useNavigate } from "react-router-dom";
import { toast } from "sonner";
import { isAxiosError } from "axios";
import type { TCrudConfig } from "@/types";
interface IUserCrudProps{
   endpoint: string,
   config: TCrudConfig
}

const useCrud = <T extends {id: number}, TRequest >({
    endpoint,
    config
}: IUserCrudProps) => {

    const api = useApi()
    const {id} = useParams()
    const isUpdateMode = !!id
    const modelId = id ? Number(id) : 0
    const {data : record, isLoading: recordLoading } =  api.useShow<T>(endpoint, Number(modelId), {enabled: modelId != 0})
    const navigate = useNavigate()

    const createApi= api.useCreate<TRequest,T>(`/v1/${config.module}`)
    const updateApi = api.useUpdate<TRequest, T>(`/v1/${config.module}`, modelId)
    
    
    const onCrudsubmit = (values: TRequest) => {
        if(isUpdateMode) {
            updateApi.mutate(values, {
                onSuccess: (response) => {
                    toast.success("Cập nhật dữ liệu thành công")  
                    navigate(`/${config.route}`)
                    console.log(response)
                }
            })
        }else {
            createApi.mutate(values, {
                onSuccess: (response) => {
                    toast.success("Thêm mới dữ liệu thành công")  
                    navigate(`/${config.route}`)
                    console.log(response)
                },  

                onError: (error) => {
                    if (!isAxiosError(error)) {
                        toast.error("Lỗi không xác định từ server")
                        return
                    }
                }
            })
        }
        }

    return {
        record,
        recordLoading,
        isUpdateMode,
        onCrudsubmit,
        createApi,
        updateApi
    }

}

export default useCrud