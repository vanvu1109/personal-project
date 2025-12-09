import { type IBreadcrumb } from "@/components/app-layout"
import UserPageSetup from "@/hooks/use-page-setup"
import AppNotice from "@/components/app-notice"
import { 
    Form, 
    FormField, 
    FormLabel, 
    FormControl, 
    FormMessage, 
    FormItem
} from "@/components/ui/form";
import AppCard from "@/components/app-card";
import CustomButton from "@/components/custom-button";
import { Input } from "@/components/ui/input"
import { zodResolver } from "@hookform/resolvers/zod"
import { useForm } from "react-hook-form"
import * as z from "zod"
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select"
import { Textarea } from "@/components/ui/textarea";
import { publish } from "@/config/const";
import type {  IUserCataLogue, Permission } from "@/types";
import useCrud from "@/hooks/use-crud";
import { type TCrudConfig } from "@/types";
import { useEffect, useMemo, useState} from "react";
import { Button } from "@/components/ui/button";
import { ScrollArea } from "@/components/ui/scroll-area"
import {
  Accordion,
  AccordionContent,
  AccordionItem,
  AccordionTrigger,
} from "@/components/ui/accordion"
import { Checkbox } from "@/components/ui/checkbox";
import { Label } from "@radix-ui/react-label";
import useApi from "@/hooks/use-api";
import { permissionCataLogue } from "@/config/const";


const breadcrumb: IBreadcrumb[] = [
    {
        name: "Quản lý nhóm thành viên",
        path: "/user_catalogue"
    },
    {
        name: "Thêm mới nhóm thành viên",
        path: "/user_catalogue/create"
    }
]

export type TUserCatalogueRequest = z.infer<typeof schema>

const schema = z.object({
  name: z
    .string()
    .min(2, { message: "Bạn chưa nhập tên nhóm" }),
  canonical: z
    .string()
    .min(2, { message: "Bạn chưa nhập từ khoá" }),
  publish: z.enum(["1", "2"],{ message: "Bạn chưa nhận publish" }),
  description: z.string().optional(),
  permissions: z.array(z.number()).min(1,{
    message: "Bạn chưa chọn quyền cho nhóm thành viên"
  })
})


const crudConfig:TCrudConfig = {
    module: "user_catalogues",
    route: "user_catalogue",
}

interface PerMissionModule {
    name: string
    permissions: Permission[]
}

interface GroupPermission {
   [key : string] : PerMissionModule
}

const getModuleName = (module : string): string => {
    return permissionCataLogue[module] || module
}

const UserCatalogueSave = () => {
    UserPageSetup({ breadcrumb })
    const api = useApi()
    const form = useForm<TUserCatalogueRequest>({
        resolver: zodResolver(schema),
        defaultValues: {
            name: "",
            canonical: "",
            publish: "2",
            description: "",
            permissions: []
        },
    })

    const selectedPermissions = useMemo(() => {
        return form.watch("permissions")
    }, [form] )

    const handlePermissionChange = (checked: boolean, permissionId: number) => {
        let newPermissions: number[]
        const currentPermissions = form.getValues("permissions")
        if(checked) {
            newPermissions = [...currentPermissions, permissionId]
        }
        else {
            newPermissions = currentPermissions.filter(id => id !== permissionId)
        }
        form.setValue("permissions", newPermissions)
        return newPermissions
    }

    useEffect(() => {
        console.log(selectedPermissions);
        
    }, [selectedPermissions])
    const {
        record,
        recordLoading,
        isUpdateMode,
        onCrudsubmit,
        createApi,
        updateApi
    } = useCrud<IUserCataLogue, TUserCatalogueRequest>({
        config: crudConfig,
        endpoint: `v1/${crudConfig.module}`,
    })


    const {data: permissions, isLoading: permissionsLoading} = api.usePaginate<Permission>(`/v1/permissions`, {sort: 'module,asc', type : 'all'})
    const permissionGruop: GroupPermission = useMemo(() => {
        if(permissionsLoading || !permissions || !permissions.data) return {}
        const permissionList = permissions.data as Permission[]
        const result = permissionList.reduce((acc: GroupPermission, permission: Permission) => {
            const module = permission.module
            if(!acc[module]) {
                acc[module] = {
                    name: getModuleName(module),
                    permissions: [] as Permission[]
                }
            }
            acc[module].permissions.push(permission)
            return acc
        }, {})
        return result
    }, [permissions, permissionsLoading])

    useEffect(() => {
        if(record && record?.data && isUpdateMode) {
            const formData = {
                ...record.data,
                publish: record.data.publish.toString()
            } as unknown as TUserCatalogueRequest
            form.reset(formData)
        }
        
    }, [record, isUpdateMode, form])


    

    return (
        <div className="flex flex-1 flex-col gap-4 p-4 pt-0 cutom-bg pt-[20px]">
            <div className="grid grid-cols-12 gap-4">
                <div className="col-span-5">
                    <AppNotice/>                
                </div>
                <div className="col-span-7">
                   <Form {...form}>
                        <form onSubmit={form.handleSubmit(onCrudsubmit)}>
                            <AppCard
                                cardTitle="Thông tin chung"
                                carDescription="Nhập đầy đủ các thông tin dưới đây"
                                loading={recordLoading}
                                
                            >
                                <div className="grid grid-cols-3 gap-4 mb-[20px]"> 
                                     <div className="col-span-1 ">
                                        <FormField
                                            control = {form.control}
                                            name="name"
                                            render={({ field }) => (
                                                <FormItem>
                                                <FormLabel>Tên nhóm thành viên</FormLabel>
                                                <FormControl>
                                                    <Input autoComplete="off" placeholder="Nhập tên nhóm thành viên" {...field} />
                                                </FormControl>
                                                <FormMessage />
                                                </FormItem>
                                            )}
                                        >
                                        </FormField>
                                     </div>
                                     <div className="col-span-1 ">
                                        <FormField
                                            control = {form.control}
                                            name="canonical"
                                            render={({ field }) => (
                                                <FormItem>
                                                <FormLabel>Từ khoá</FormLabel>
                                                <FormControl>
                                                    <Input autoComplete="off" placeholder="Nhập từ khoá" {...field} />
                                                </FormControl>
                                                <FormMessage />
                                                </FormItem>
                                            )}
                                        >
                                        </FormField>
                                     </div>
                                     <div className="col-span-1 ">
                                       <FormField
                                            control = {form.control}
                                            name="publish"
                                            render={({ field }) => (
                                                <FormItem>
                                                <FormLabel>Trạng thái</FormLabel>
                                                <FormControl>
                                                    <Select
                                                        value={field.value}
                                                        onValueChange={field.onChange}
                                                    >
                                                        <SelectTrigger className="w-[full]">
                                                            <SelectValue placeholder="Chọn trạng thái" />
                                                        </SelectTrigger>
                                                        <SelectContent>
                                                        {publish.map((item) => (
                                                            <SelectItem key={item.value} value={item.value} defaultValue={field.value}>
                                                                {item.label}
                                                            </SelectItem>
                                                        ))}
                                                        </SelectContent>
                                                        </Select>
                                                </FormControl>
                                                <FormMessage />
                                                </FormItem>
                                            )}
                                        >
                                        </FormField>
                                     </div>
                                </div>
                                <FormField
                                    control = {form.control}
                                    name="description"
                                    render={({ field }) => (
                                        <FormItem>
                                        <FormLabel>Mô tả ngắn</FormLabel>
                                        <FormControl>
                                            <Textarea {...field}className="h-[180px]"/>
                                        </FormControl>
                                        <FormMessage />
                                        </FormItem>
                                    )}
                                >
                                </FormField>
                                <CustomButton 
                                    title="Lưu" 
                                    type="submit"
                                    classname="cursor-pointer mt-[10px]"
                                    processing={createApi.isPending || updateApi.isPending} 
                                />
                                
                            </AppCard>

                            <AppCard
                                classname="mt-[20px]"
                                cardTitle="Danh sách quyền của nhóm thanhg viên"
                                carDescription="Chọn các quyền mà nhóm thành viên có thể thao tác được"
                                loading={recordLoading}
                            >
                                <div className="flex justify-between items-center mb-[20px]">
                                    <div className="text-sm text-[blue]">
                                        Đã chọn <span>0</span>/ <span>100</span>
                                    </div>
                                    <div className="flex space-x-2 ">
                                        <Button
                                            type="button"
                                            variant="ghost"
                                            className="text-gray-600 hover:text-gray-800 text-sm cursor-pointer "
                            
                                        >
                                            Bỏ chọn tất cả
                                        </Button>
                                        <Button
                                            type="button"
                                            variant="ghost"
                                            className="text-blue-600 hover:text-blue-800 text-sm cursor-pointer "
                            
                                        >
                                           Chọn tất cả
                                        </Button>
                                    </div>
                                </div>
                                    <FormField
                                        control={form.control}
                                        name="permissions"
                                        render={() => (
                                            <FormItem>
                                                <FormMessage className="mb-[20px]"/>
                                            </FormItem>
                                        )}

                                    />
                                    <ScrollArea className="h-[600px] w-[full] rounded-md border p-4">
                                        <Accordion
                                            type="multiple"
                                            className="w-full"
                                            defaultValue={["item-1"]}
                                            >

                                                {Object.entries(permissionGruop).map(([moduleKey, module]) => (
                                                <AccordionItem 
                                                    value={moduleKey}
                                                    key={moduleKey}
                                                    className="border rounded-[10px] mb-[15px] data-[state=open]:pb-[15px]"
                                                >

                                                <div className="flex w-full relative">
                                                    <div className="absolute top-1/2 left-4 -translate-y-1/2 z-10">
                                                        <Checkbox
                                                            id={`module-${moduleKey}`}
                                                            className="cursor-pointer size-4"
                                                        />
                                                    </div>
                                                    <AccordionTrigger className="w-full pl-12 pr-4 hover:bg-slate-50 hover:no-underline rounded-t-md flex items-center cursor-pointer ">
                                                        <Label  htmlFor={`module-${moduleKey}`}   className="text-blue font-normal cursor-pointer">
                                                            {module.name}
                                                        </Label>
                                                    </AccordionTrigger>
                                                </div>
                                                <AccordionContent className="px-4 pt-2 pb-4">
                                                        <div className="grid grid-cols-4 gap-y-2 pl-10">
                                                           {module.permissions.map((permission) => (
                                                                <div className="flex items-center space-x-2" key={permission.id}>
                                                                    <Checkbox
                                                                        id={`moduleKey-${permission.id}`}
                                                                        className="cursor-pointer size-4"
                                                                        onCheckedChange={(checked) => handlePermissionChange(checked === true, permission.id)}
                                                                    />
                                                                    <Label
                                                                        htmlFor={`moduleKey-${permission.id}`}
                                                                        className="text-blue font-normal cursor-pointer"
                                                                    >
                                                                        {permission.name}
                                                                    </Label>
                                                            </div>
                                                           ))}
                                                        </div>
                                                       
                                                </AccordionContent> 
                                            </AccordionItem>
                                            ))}                                 
                                            </Accordion>
                                    </ScrollArea>
                            </AppCard>
                        </form>
                   </Form>
                </div>
            </div>
        </div>
    )
}

export default UserCatalogueSave