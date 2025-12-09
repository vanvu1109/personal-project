import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue
} from "@/components/ui/select"

import { Input } from "./ui/input"
import { type TFilter } from "@/config/const"
import { Button } from "./ui/button"
import { Search } from "lucide-react"
import { useState } from "react"


interface IAppFilterProps {
  filters:  TFilter[],
  onFilterChange: (filters: Record<string, string>) => void
}

export default function AppFilter({ filters, onFilterChange }: IAppFilterProps) {

    const [filterValue, setFilterValue] = useState<Record<string, string>>({})
    const [keyword, setKeyword] = useState<string>("")

    const handleFilterSubmit = (e: React.FormEvent<HTMLFormElement>) => {
        e.preventDefault()
        const formFilter:Record<string, string> = {...filterValue}
        formFilter.keyword = keyword
        onFilterChange(formFilter)
    }

    const handleKeywordChange = ( key: string, value: string) => {
       setFilterValue((prev) => ({ ...prev, [key]: value }))
    }



  return (
    <form onSubmit={handleFilterSubmit}> 
        <div className="flex w-full items-center space-x-2">
            {filters.map((filter) => {
                if (filter.type === "single") {
                return (
                    <div className="mr-[10px]" key={filter.id}>
                    <Select 
                        defaultValue={filter.defaultValue ?? ""}
                        onValueChange={(value) => handleKeywordChange(filter.id, value)}
                    >
                        <SelectTrigger className="w-[180px] cursor-pointer rounded-[4px]">
                        <SelectValue placeholder={filter.placeholder} />
                        </SelectTrigger>
                        <SelectContent>
                        {filter.options?.map((item) => (
                            <SelectItem
                            key={item.value}
                            value={item.value}
                            className="cursor-pointer"
                            >
                            {item.label}
                            </SelectItem>
                        ))}
                        </SelectContent>
                    </Select>
                    </div>
                )
                }
            })}
            <div className="flex w-full max-w-sm items-center space-x-2">
                <Input
                type="text"
                className="text-[12px] w-full"
                placeholder="Nhập từ khóa tìm kiếm"
                value={keyword}
                onChange={(e) => setKeyword(e.target.value)}
                />
            </div>

            <Button
                type="submit"
                className="shadown rounded-[4px] cursor-pointer"
            >
                <Search/>      
                </Button>   
        </div>
    </form>
  )
}
