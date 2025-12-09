import type { IApiOk, IApiError, IApiMessage, IProcessEntity, TPaginate } from "@/types"
import { useMutation, useQuery } from "@tanstack/react-query"
import { AxiosError } from "axios"
import { baseService } from "@/service/base.service"
import { buildEndpointWithQueryString } from "@/lib/helper"
// import { toast } from "sonner"
const useApi = () => {
  const useCreate = <P, E>(endpoint: string) => {
    return useMutation<IApiOk<E>,AxiosError<IApiMessage | IApiError<IProcessEntity<P>>>,P> 
    ({
      mutationFn: (payload: P) => baseService.create<P, E>(payload, endpoint)
    })
  }

  const useUpdate = <P, E>(endpoint: string, id: number) => {
    return useMutation<IApiOk<E>,AxiosError<IApiMessage | IApiError<IProcessEntity<P>>>,P> 
    ({
      mutationFn: (payload: P) => baseService.update<P, E>(payload, endpoint, id)
    })
  }

  const usePatch = <P extends Record<string, number>, E>(endpoint: string) => {
    return useMutation<IApiOk<E>,AxiosError<IApiMessage | IApiError<IProcessEntity<P>>>,{payload: P, id: number}>
    ({
      mutationFn: ({payload, id}) => baseService.patch<P, E>(endpoint, id, payload)
    })
  }

  const usePaginate = <T>(endpoint: string, queryParams?: Record<string, string>) => {
    const fullUrl = buildEndpointWithQueryString(endpoint, queryParams)
    return useQuery<
      IApiOk<TPaginate<T> | T[]>,
      AxiosError<IApiMessage>
      >
      ({
          queryKey :  [endpoint, queryParams],
          queryFn: () => baseService.paginate<T>(fullUrl),
      })
  }

  const useShow = <T>(endpoint: string, id: number, options: {enabled?: boolean})  => {
    return useQuery<IApiOk<T>,AxiosError<IApiMessage>>
      ({
          queryKey :  [endpoint, id],
          queryFn: () => baseService.show<T>(endpoint, id),
          enabled: options.enabled ?? true
      })
  }

  const useBulkDelete = (ids: number[], endpoint: string) => {
    return useMutation<IApiMessage,AxiosError<IApiMessage, unknown>>({
      mutationFn: () => baseService.bulkDelete(`v1/${endpoint}/bulk/destroy`, ids)
    })
  }

  const useDelete = (endpoint: string) => {
    return useMutation<IApiMessage,AxiosError<IApiMessage, unknown>, { id: number }>({
      mutationFn: ({id}) => baseService.delete(`${endpoint}`, id) 
    })
  }

  return { useCreate, usePaginate, usePatch, useBulkDelete, useDelete, useShow, useUpdate }
}


export default useApi