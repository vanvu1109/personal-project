import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
  CardFooter,
  CardDescription
} from "@/components/ui/card"
import { Loader2 } from "lucide-react"
import type { JSX } from "react"
interface IAppCardPros {
    classname?: string,
    isShowHeader?: boolean,
    cardTitle: string,
    carDescription?: string,
    isShowFooter?: boolean,
    footerchildren?: JSX.Element
    children: React.ReactNode,
    loading?: boolean | undefined
}
export default function AppCard({
    classname,
    isShowHeader = true,
    cardTitle,
    carDescription,
    isShowFooter = false,
    footerchildren,
    children,
    loading = false
    
}:IAppCardPros) {
    return (
        <Card className= {`relative rounded-[5px] gap-4 overflow-hidden pt-[20px]  ${classname ? classname : ''}` }>
           {isShowHeader && (
                <CardHeader className="border-b">
                    <CardTitle className="uppercase">{cardTitle}</CardTitle>
                    {carDescription && (
                        <CardDescription>{carDescription}</CardDescription>
                    )}
                </CardHeader>
            )}
            <CardContent>
                {children}
            </CardContent>
            {isShowFooter && (
                <CardFooter>
                    {footerchildren ? footerchildren : null}
                </CardFooter>
            )}
            {loading && (
                <div className="absolute top-0 left-0 flex h-full w-full items-center justify-center bg-white/50">
                    <Loader2 className="animate-spin" />
                </div>
            )}
        </Card>
    )
}