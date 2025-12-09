export type TSelectOptionItem = {
    value: string,
    label: string
}

export const publish : TSelectOptionItem[] = [
    {
        value: '1',
        label: 'Không xuất bản'
    },
    {
        value: '2',
        label: 'Xuất bản'
    }
]

export const perpage: string[] = ['10', '20', '30', '40', '50', '60', '100']

export type TFilter = {
   id: string,
   placeholder?: string,
   defaultValue?: string,
   options: TSelectOptionItem[],
   type?: 'single' | 'multiple'
}

export const basefilters: TFilter[] = [
    {
        id: 'perpage',
        placeholder: 'Chọn số bản ghi',
        defaultValue: '10',
        options: [
            ...perpage.map((item) =>
                ({ 
                    value: item, 
                    label: `${item} bản ghi` 
                })
            )
        ],
        type: 'single'
    },
    {
        id: 'publish',
        placeholder: 'Chọn trạng thái',
        options: [
            {value: '0', label: 'Chọn tất cả trạng thái'},
            ...publish
        ],
        type: 'single'
    },
        // {
        //     id: 'mutiple_publish',
        //     placeholder: 'Chọn trạng thái',
        //     options: [
        //         {value: '0', label: 'Chọn tất cả trạng thái'},
        //         ...publish
        //     ],
        //     type: 'multiple'
        // },

]

export const permissionCataLogue: Record<string, string> = {
    'user_catalogues': 'Quản lý nhóm thành viên',
    'users': 'Quản lý thành viên',
    'permissions': 'Quản lý quyền',
}