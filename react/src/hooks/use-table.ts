import { useMemo } from "react";
import { useSearchParams } from "react-router";
import { type TFilter } from "@/config/const";

interface IUseTableProps {
    initFilters: TFilter[]
}

export default function useTable({ initFilters }: IUseTableProps) {
    const [searchParams, setSearchParams] = useSearchParams();

    // queryParams derive trực tiếp từ searchParams
    const queryParams = useMemo(() => {
        const params: Record<string, string> = {}; 

        // keyword
        const keyword = searchParams.get("keyword");
        if (keyword && keyword.trim() !== "") {
            params.keyword = keyword;
        }

        // các filter initFilters
        initFilters.forEach(filter => {
            const value = searchParams.get(filter.id);
            if (value && value.trim() !== "") {
                params[filter.id] = value;
            }
        });

        // page
        const page = searchParams.get("page");
        if (page && page.trim() !== "") {
            params.page = page;
        }

        return params;
    }, [searchParams, initFilters]);

    // hàm thay đổi filter
    const handleFilterChange = (filters: Record<string, string>) => {
        const newParams = new URLSearchParams(searchParams);
        Object.entries(filters).forEach(([key, value]) => {
            newParams.set(key, value);
        });
        newParams.set("page", "1"); // reset page
        setSearchParams(newParams);
    };

   const handlePageChange = (page: number) => {
        setSearchParams((queryParams) => {
            const newParams = new URLSearchParams(queryParams);
            newParams.set("page", page.toString());
            return newParams;
        })
    };

    return { queryParams, handleFilterChange, handlePageChange }; 
};

