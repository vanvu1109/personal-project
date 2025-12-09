import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table"
import { type TColum } from "@/types"
import type { JSX } from "react"

interface IAppTableProps<T> {
  colums: TColum[]
  data: T[]
  render: (item: T) => JSX.Element
}

export default function AppTable<T>({
  colums,
  data,
  render,
}: IAppTableProps<T>) {
  return (
    <Table className="border rounded-[5px]">
      <TableHeader className="bg-gray-200">
        <TableRow>
          {colums.map((col) => (
            <TableHead
              key={col.key}
              className={col.clasName ? col.clasName : ""}
            >
              {col.label}
            </TableHead>
          ))}
        </TableRow>
      </TableHeader>

      <TableBody>
        {data.length === 0 ? (
          <TableRow>
            <TableCell
              colSpan={colums.length}
              className="text-center py-4 text-red-500"
            >
              Không có dữ liệu
            </TableCell>
          </TableRow>
        ) : (
          data.map((item) => render(item))
        )}
      </TableBody>
    </Table>
  )
}
