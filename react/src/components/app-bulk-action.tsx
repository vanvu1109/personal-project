import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select"
import { useState } from "react"
import AppConfimDialog from "./app-dialog-confirm"
import { baseService } from "@/service/base.service"
import { toast } from "sonner"
import { useQueryClient } from "@tanstack/react-query"
export type TBulkAction = {
    label: string,
    confirm?: boolean,
    conformTile?: string
    confirmDescription?: string,
    run: (ids : number[], endpont: string) => void | Promise<void>
}

export type TPublish = {
    id: number,
    publish: number
}
const defaultAction: TBulkAction[] = [
    {
        label: 'Xóa nhiều bảng ghi',
        confirm: true,
        conformTile: 'Bạn có chắc chắn xoá bảnn ghi này',
        confirmDescription: 'Lưu ý: Hành động này không thể đảo ngược hãy chắc chán bạn muốn xoá',
        run: async(ids: number[], endpoint: string) => {
            await baseService.bulkDelete(`${endpoint}/bulk/destroy`, ids)
            toast.success('Xóa nhiều bảng ghi thành công')
        }
    },
    {
        label: 'Cập nhật trạn thái: Bật',
        run: async(ids: number[], endpoint: string) => {
            const data = ids.map((id) => ({
                id,
                publish: 2}
            ))

            await baseService.bulkPatch<TPublish[]>(`${endpoint}/bulk/update`, data)
            toast.success('Cập nhật nhiều trạng thái thành công')         
        },
    },
    
    {
        label: 'Cập nhật trạn thái: Tắt',
        run: async(ids: number[], endpoint: string) => {
            const data = ids.map((id) => ({
                id,
                publish: 1}
            ))

            await baseService.bulkPatch<TPublish[]>(`${endpoint}/bulk/update`, data)
            toast.success('Cập nhật nhiều trạng thái thông')
            
         
        }
    },

]
interface IAppbulkActionProps {
    classname?: string
    action?: TBulkAction[],
    endpoint: string,
    selectedIds: number[],
    setSelectedIds: (ids: number[]) => void,
    queryParams: Record<string, string>
}
const AppbulkAction = ({
    classname,
    action = [],
    endpoint,
    selectedIds,
    setSelectedIds,
    queryParams
}: IAppbulkActionProps) => {

    const queryClient = useQueryClient()

    const mergeAction = [...defaultAction, ...action]
    const  [openDialog, setOpenDialog] = useState<boolean>(false)
    const [pendingAction, setPendingAction] = useState<TBulkAction | null>(null)
    const [processing,setProcessing] = useState<boolean>(false)
    const handleAction = (index: string) => {
        const action = mergeAction[Number(index)]
        if (!action) return
        
        if(action.confirm){
            setPendingAction(action)
            setOpenDialog(true)
        }else{
            action.run(selectedIds, endpoint)
            queryClient.invalidateQueries({queryKey: [endpoint, queryParams]})
            setSelectedIds([])
        }
        
    }

    const handelConfirm = async () => {
        if(!pendingAction) return
        try {
            setProcessing(true)
            await pendingAction.run(selectedIds, endpoint)
            queryClient.invalidateQueries({queryKey: [endpoint, queryParams]})
            setOpenDialog(false)
            setSelectedIds([])
        }finally{
            setProcessing(false)
        }
    }
    return (
        <div className={`${classname ? classname : ''}`} >
            <Select
                onValueChange={handleAction}
            >
                <SelectTrigger className="w-[250px]">
                    <SelectValue placeholder="Chọn tác vụ" />
                </SelectTrigger>
                <SelectContent>
                    {
                        mergeAction.map((item, index) => (
                            <SelectItem key={index} value={String(index)}>
                                {item.label}
                            </SelectItem>
                        ))
                    }
                </SelectContent>
            </Select>

            {pendingAction && (
                <AppConfimDialog
                    title={pendingAction.conformTile}
                    description={pendingAction.confirmDescription}
                    onConFirm={handelConfirm}
                    open={openDialog}
                    onOpenChange={setOpenDialog}
                    processing={processing}
                />
            )}
        </div>
    )
}

export default AppbulkAction