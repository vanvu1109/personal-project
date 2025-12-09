import { useOutletContext } from "react-router"
import type { IBreadcrumb } from "@/components/app-layout"
import { useEffect } from "react"

export type DasboardLayoutContext = {
   setBreadcrumb: (breadcrumb: IBreadcrumb[]) => void
}

interface IUsePageSetupProps {
    breadcrumb: IBreadcrumb[]   
}
const UserPageSetup = ({
    breadcrumb
}:IUsePageSetupProps) => {
    const { setBreadcrumb } = useOutletContext<DasboardLayoutContext>()
    useEffect(() => {
        setBreadcrumb(breadcrumb)
    }, [breadcrumb, setBreadcrumb])
    return {
        breadcrumb
    }
}

export default UserPageSetup