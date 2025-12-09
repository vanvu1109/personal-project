import { Button } from "./ui/button";
import { Loader2 } from "lucide-react";

interface ICustomButtonProps {
    title: string,
    type: 'button' | 'submit',
    classname?: string,
    processing?: boolean
}

export default function CustomButton({
    title,
    type = 'submit',
    classname,
    processing
}: ICustomButtonProps) {
    return (
        <Button 
            disabled={processing} 
            className={`rounded-[5px] ${classname ? classname : ''}` } 
            type={type}
        >
            {processing ? (
                <div className="flex items-center gap-2">
                    <Loader2 className="w-4 h-4 animate-spin" />
                    <span>Đang xử lý...</span>
                </div>
            ) : (
                title
            )}
        </Button>
    );
}
