import { type IBreadcrumb } from "@/components/app-layout"
import UserPageSetup from "@/hooks/use-page-setup"
import AppCard from "@/components/app-card"
import { Link } from "react-router"
import { Button } from "@/components/ui/button"
import { Edit, PlusCircle } from "lucide-react"
import AppFilter from "@/components/app-filter"
import {basefilters } from "@/config/const"
import AppTable from "@/components/app-table"
import { type IUserCataLogue } from "@/types"
import useTable from "@/hooks/use-table"
import React, { useState} from "react"
import {
  TableCell,
  TableRow,
} from "@/components/ui/table"
import { Checkbox } from "@/components/ui/checkbox"
import { Trash2 } from "lucide-react"
import usePage from "@/hooks/use-page"
import { AppPaginate } from "@/components/app-paginate"
import { Switch } from "@/components/ui/switch"
import type { TSwitches } from "@/hooks/use-switches"
import AppbulkAction from "@/components/app-bulk-action"
import AppConfimDialog from "@/components/app-dialog-confirm"
import { type TPageConfig } from "@/types"

const breadcrumb: IBreadcrumb[] = [
    {
        name: "Quản lý nhóm thành viên",
        path: "/user_catalogue"
    }
]

const pageConfig: TPageConfig<IUserCataLogue> = {
    title : "Quản lý danh sách nhóm thành viên",
    description : "Quản lý chi tiết nhóm thành viên bao gồm lọc, tìm kiếm, thêm mới....",
    module: "user_catalogues",
    route: "user_catalogue",   
    filters: basefilters,
    fields: ['publish'],
    colums: [
        {key: 'id', label: 'ID', clasName: 'w-[60px]'},
        {key: 'name', label: 'Tên nhóm', clasName: 'w-[40%]'},
        {key: 'canonical', label: 'Từ khoá', clasName: 'w-[100px]'},
        {key: 'description', label: 'Mô tả', clasName: 'w-[100px]'},
        {key: 'createdAt', label: 'Ngày tạo', clasName: ''},
        {key: 'updatedAt', label: 'Ngày cập nhật', clasName: ''},
        {key: 'publish', label: 'Trạng thái', clasName: 'w-[120px] text-center'},
        {key: 'action', label: 'Thao tác', clasName: 'w-[120px] text-center'},
    ]
}

const TableRowComponent = React.memo(({
    item,
    switches,
    onSwitchChange,
    onCheckedItemChange,
    checked,
    onDelete,
    deletePending
}: {
    item: IUserCataLogue
    switches: Partial<TSwitches<IUserCataLogue>>
    onSwitchChange: (id: number, currenValue: number, field: keyof IUserCataLogue) => void
    onCheckedItemChange: (id: number, checked: boolean) => void,
    checked: boolean,
    onDelete: (id: number) => void,
    deletePending: boolean
}) => {
    
    const [openDialog, setOpenDialog] = useState<boolean>(false)
    
    return (
      <TableRow key={item.id} className={`cursor-pointer ${checked ? 'bg-[#ffc]' : ""}`}>
            <TableCell >
                <Checkbox 
                    className={`w-4 h-4 border border-gray-300 rounded cursor-pointer }`}
                    onCheckedChange={(checked) => onCheckedItemChange(item.id, checked as boolean)}  
                    checked={checked}
                 />
            </TableCell>
            <TableCell>{item.id}</TableCell>
            <TableCell>{item.name}</TableCell>
            <TableCell>{item.canonical}</TableCell>
            <TableCell>{item.description}</TableCell>
            <TableCell>{item.createdAt}</TableCell>
            <TableCell>{item.updatedAt}</TableCell>
            <TableCell className="text-center">
                <Switch 
                    checked={switches.publish?.[item.id] } 
                    className="cursor-pointer"
                    onCheckedChange={() => onSwitchChange(item.id, item.publish, 'publish')} 
                />
            </TableCell>
            <TableCell >
                <div className="flex justify-center items-center space-x-1 gap-2">
                    <Link to={`/${pageConfig.route}/edit/${item.id}`}>
                        <Button className="size-7 p-0 bg-blue-500 cursor-pointer rounded-[4px]">
                        <Edit/>
                        </Button>
                    </Link>
                    
                   <AppConfimDialog
                        title= 'Bạn có chắc chắn xoá bảnn ghi này'
                        description = 'Lưu ý: Hành động này không thể đảo ngược hãy chắc chán bạn muốn xoá'
                        onConFirm = {() => onDelete(item.id)}
                        open = {openDialog}
                        onOpenChange={setOpenDialog}
                        processing = {deletePending}
                   >
                      <Button 
                        className="size-7 p-0 bg-red-500 cursor-pointer rounded-[4px]" 
                    >
                        <Trash2/>
                    </Button>
                   </AppConfimDialog>
                </div>
            </TableCell>
        </TableRow>
    )
}
)

const UserCatalogueIndex = () => {

    UserPageSetup({ breadcrumb })
    
    const { 
        handleFilterChange, 
        queryParams,
        handlePageChange,
    } = useTable({ initFilters: pageConfig.filters })
    
    const {
        paginateLinks,
        isLoading,
        tableData,
        switches,
        handleSwitchChange,
        setSelectedIds,
        selectedIds,
        IsAllChecked,
        handleCheckItem,
        handleIsAllChecked,
        handleDeleteRow,
        deletePending
    } = usePage<IUserCataLogue>({ pageConfig, queryParams })
     
    return (

       <div className="flex flex-1 flex-col gap-4 p-4 pt-0 cutom-bg pt-[20px]">
            <AppCard
                isShowHeader={true}
                cardTitle={pageConfig.title}
                carDescription={pageConfig.description}
                isShowFooter={true}
                footerchildren={
                       (
                        <AppPaginate
                            links={paginateLinks.links}
                            currentPage={paginateLinks.current_page}
                            onPageChange={(page: number) => handlePageChange(page)}
                        />
                       )    
                    }
                loading={isLoading}
                >
                <div className="flex items-center justify-between mb-[20px]">
                    <div className="flex items-center">
                        {selectedIds.length > 0 && (
                            <AppbulkAction 
                                classname="mr-[10px]"
                                endpoint={`v1/${pageConfig.module}`}
                                selectedIds={selectedIds}
                                setSelectedIds={setSelectedIds}
                                queryParams={queryParams}
                            />
                        )}
                        <AppFilter  
                            filters={pageConfig.filters}
                            onFilterChange={handleFilterChange}
                        />
                    </div>
                    <div/>
                        
                    <Link to="/user_catalogue/create" className="ml-[10px]">
                        <Button className="shadown rounded-[4px] cursor-pointer">
                            <PlusCircle className="mr-[5px]" />
                            Thêm bản ghi mới
                        </Button>
                    </Link>
                </div>
                <AppTable 
                    colums={[
                        {   key: 'checkbox', 
                            label : 
                                <Checkbox 
                                    className="w-4 h-4 border border-gray-300 rounded cursor-pointer" 
                                    checked={IsAllChecked}
                                    onCheckedChange={(checked) => handleIsAllChecked(Boolean(checked))}
                                />
                        },
                        ...pageConfig.colums
                    ]}
                    data={tableData}
                    render={(item: IUserCataLogue) => (
                        <TableRowComponent 
                            key={item.id}
                            item={item}
                            switches={switches}
                            onSwitchChange={handleSwitchChange}
                            onCheckedItemChange={handleCheckItem}
                            checked={selectedIds.includes(item.id)}    
                            onDelete={() => handleDeleteRow(item.id)} 
                            deletePending={deletePending}                     
                        />
                    )}  
                />
            </AppCard>
        </div>
    )
}

export default UserCatalogueIndex