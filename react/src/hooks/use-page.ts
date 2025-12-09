import type { TPageConfig } from "@/types"
import useApi from "./use-api"
import { useCallback, useMemo, useState } from "react"
import type { TPaginate } from "@/types"
import useSwitch from "./use-switches"
import { toast } from "sonner"
import { useQueryClient } from "@tanstack/react-query"




interface IUserPageProps<T> {
    pageConfig: TPageConfig<T>,
    queryParams: Record<string, string>
}
const usePage = <T extends { id: number }>({
    pageConfig,
    queryParams
}: IUserPageProps<T>) => {
    const api = useApi()
    const queryClient = useQueryClient()

    const endpoint = `v1/${pageConfig.module}`
    const {data: records, isLoading} = api.usePaginate<T>(`${endpoint}`, queryParams)
    const [selectedIds, setSelectedIds] = useState<number[]>([])
    const tableData = useMemo(()=>{
        if(records && records.data && 'data' in records.data)
        {
            return records.data.data
        }
        return []
       },[records]) 

    const {switches, handleSwitchChange} = useSwitch({items: tableData, fields: pageConfig.fields, endpoint: `v1/${pageConfig.module}`})

    const paginateLinks = useMemo(() => {
        if (records?.data && !Array.isArray(records.data)) {
            return records.data
        }
        return {} as TPaginate<T>
    }, [records])
    const handleCheckItem = useCallback((id: number, checked: boolean) => {
        if (checked) {
            setSelectedIds(prev => [...prev, id])
        } else {
            setSelectedIds(prev => prev.filter(item => item !== id))
        }
    }, [])
        

    const IsAllChecked = useMemo(() => {
        return selectedIds.length === tableData.length
    }, [selectedIds, tableData])

    const handleIsAllChecked = useCallback((checked: boolean) => {
        if (checked) {
            setSelectedIds(tableData.map(item => item.id))
        } else {
            setSelectedIds([])
        }
    }, [tableData])

    const deleteMutation = api.useDelete(`v1/${pageConfig.module}`)

    const handleDeleteRow = useCallback((id: number) => {
       deleteMutation.mutate({id},
        {
            onSuccess: () => {
                toast.success('Xóa dữ liệu thành công')
                queryClient.invalidateQueries({queryKey: [endpoint, queryParams]})
            },
            onError: () => {
                toast.error('Lỗi xóa dữ liệu')
            }
        },
       )
    }, [deleteMutation, endpoint, queryParams, queryClient])
    
    return {
        records,
        paginateLinks,
        isLoading,
        tableData,
        switches,
        handleSwitchChange,
        selectedIds,
        deletePending: deleteMutation.isPending,
        setSelectedIds,
        handleCheckItem,
        IsAllChecked,
        handleIsAllChecked,
        handleDeleteRow
    }
}

export default usePage