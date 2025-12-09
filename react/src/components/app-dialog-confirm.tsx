import {
  AlertDialog,
  AlertDialogCancel,
  AlertDialogContent,
  AlertDialogDescription,
  AlertDialogFooter,
  AlertDialogHeader,
  AlertDialogTitle,
  AlertDialogTrigger
} from "@/components/ui/alert-dialog"
import { Button } from "./ui/button"
import { Loader2 } from "lucide-react"
import { type JSX } from "react/jsx-runtime"
interface IAppConfirmDialogProps {
    open: boolean,
    onOpenChange: (open: boolean) => void,
    title?: string,
    processing?: boolean
    description?: string,
    onConFirm: () => void,
    children?: JSX.Element
}
const AppConfimDialog = ({
    open,
    onOpenChange,
    title,
    description,
    onConFirm,
    processing,
    children
}: IAppConfirmDialogProps) => {
  return (
    <AlertDialog
        open = {open}
        onOpenChange={onOpenChange}
    >
      {children ? (
         <AlertDialogTrigger asChild>
        {children}
      </AlertDialogTrigger>
      ): null
      }
      <AlertDialogContent>
        <AlertDialogHeader>
          <AlertDialogTitle>{title}</AlertDialogTitle>
          <AlertDialogDescription>
           {description}
          </AlertDialogDescription>
        </AlertDialogHeader>
        <AlertDialogFooter>
          <AlertDialogCancel className="cursor-pointer">Huỷ thao tác</AlertDialogCancel>
          <Button
            type="submit"
            className="w-[150px] bg-red-400 hver:bg-red-500 cursor-pointer"
            tabIndex={4}
            onClick={onConFirm}
            disabled={processing}
          >
            Xác nhận
            {processing && (
              <Loader2 className="w-4 h-4 animate-spin" />
            )}
          </Button>
        </AlertDialogFooter>
      </AlertDialogContent>
    </AlertDialog>
  )
}


export default AppConfimDialog