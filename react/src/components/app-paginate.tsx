import {
  Pagination,
  PaginationContent,
//   PaginationEllipsis,
  PaginationItem,
  PaginationLink,
  PaginationNext,
  PaginationPrevious,
} from "@/components/ui/pagination"
import type { TLink } from "@/types"

interface IAppPaginateProps {
    links: TLink[],
    currentPage: number,
    onPageChange: (page: number) => void
}
export function AppPaginate({
    links,
    currentPage, 
    onPageChange
}: IAppPaginateProps) {

    if(!links || links.length <= 3) return null
    const prevLink = links.find(link => link.label=== 'pagination.previous')
    const nextLink = links.find(link => link.label=== 'pagination.next')
    const paginateLinks = links.filter(link => link.label !== 'pagination.previous' && link.label !== 'pagination.next')
  return (
    <Pagination>
      <PaginationContent>
        
      {prevLink && (
          <PaginationItem>
            <PaginationPrevious 
                href="#" 
                onClick={(e) => { 
                    e.preventDefault()
                    onPageChange(currentPage - 1)
                }} 
            />
        </PaginationItem>
      )}

       {paginateLinks && paginateLinks.map((link, index) => {
        return (
            <PaginationItem key={index} >
                <PaginationLink 
                    isActive={link.active} 
                    href="#"
                    onClick={(e) => {
                        e.preventDefault()
                        onPageChange(Number(link.label))
                    }}
                >
                    {link.label}
                </PaginationLink>
            </PaginationItem>
        )
       })}

        {nextLink && (
            <PaginationItem>
                <PaginationNext
                    href="#" 
                    onClick={(e) => { 
                        e.preventDefault()
                        onPageChange(currentPage + 1)
                }} 
                />
            </PaginationItem>
        )}
      </PaginationContent>
    </Pagination>
  )
}