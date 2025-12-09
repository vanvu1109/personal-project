import { AppSidebar } from "@/components/app-sidebar"
import {
  Breadcrumb,
  BreadcrumbItem,
  BreadcrumbLink,
  BreadcrumbList,
//   BreadcrumbPage,
  BreadcrumbSeparator,
} from "@/components/ui/breadcrumb"
import { Separator } from "@/components/ui/separator"
import {
  SidebarInset,
  SidebarProvider,
  SidebarTrigger,
} from "@/components/ui/sidebar"
import { Outlet } from "react-router-dom"
import { useState } from "react"
import React from "react"

export interface IBreadcrumb {
    name: string,
    path: string
}
export default function AppLayout() {

    const [breadcrumb, setBreadcrumb] =useState<IBreadcrumb[]>([]);
    return (
        <SidebarProvider>
        <AppSidebar />
        <SidebarInset>
            <header className="flex h-16 shrink-0 items-center gap-2 transition-[width,height] ease-linear group-has-data-[collapsible=icon]/sidebar-wrapper:h-12">
            <div className="flex items-center gap-2 px-4">
                <SidebarTrigger className="-ml-1" />
                <Separator
                orientation="vertical"
                className="mr-2 data-[orientation=vertical]:h-4"
                />
                <Breadcrumb>
                <BreadcrumbList>
                    <BreadcrumbItem className="hidden md:block">
                       <BreadcrumbLink href="/dashboard"> 
                            Dashboard 
                       </BreadcrumbLink>
                    </BreadcrumbItem>
                   {breadcrumb.map(item => (
                       <React.StrictMode key={item.name}>
                        <BreadcrumbSeparator className="hidden md:block" />
                        <BreadcrumbLink href={item.path}> 
                            {item.name}
                        </BreadcrumbLink>
                       </React.StrictMode>
                   ))}
                </BreadcrumbList>
                </Breadcrumb>
            </div>
            </header>

            <Outlet context={{setBreadcrumb }}/>
        </SidebarInset>
        </SidebarProvider>
    )
}