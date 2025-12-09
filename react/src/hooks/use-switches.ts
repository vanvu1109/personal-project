import { useCallback, useEffect, useState } from "react";
import useApi from "./use-api";

interface IUserSwitchProps<T> {
    items: T[] | undefined;
    fields: (keyof T)[];
    activeValue?: number;
    inactiveValue?: number;
    endpoint: string;
}

export type TSwitches<T> = Record<keyof T, Record<number, boolean>>;

const useSwitch = <T extends { id: number }>({
    items,
    fields,
    activeValue = 2,
    inactiveValue = 1,
    endpoint
}: IUserSwitchProps<T>) => {
    const api = useApi();

    const patchUpdate = api.usePatch<Record<keyof T, number>, T>(endpoint);

    const [switches, setSwitches] = useState<Partial<TSwitches<T>>>({});

    useEffect(() => {
        if (!items) return;

        const initSwitches: Partial<TSwitches<T>> = fields.reduce((acc, field) => {
            acc[field] = items.reduce((fieldAcc, item) => {
                const status = item[field] as number;
                fieldAcc[item.id] = status === activeValue; 
                return fieldAcc;
            }, {} as Record<number, boolean>);
            return acc;
        }, {} as Partial<TSwitches<T>>);

        setSwitches(initSwitches);
    }, [items, fields, activeValue]);

   const handleSwitchChange = useCallback((id: number, currentValue: number, field: keyof T) => {
            const newValue  = currentValue === activeValue ? inactiveValue : activeValue;
            const prevValue = switches[field]?.[id] ?? false;
            // update UI
            setSwitches(prev => ({
            ...prev,
            [field]: {
                ...(prev[field] as Record<number, boolean>),
                [id]: !(prev[field] as Record<number, boolean>)[id] 
            }
            }));

            // update API
            patchUpdate.mutate({id, payload: {[field]: newValue} as Record<keyof T, number>}, {
                onError: () => {
                    setSwitches(prev => ({
                    ...prev,
                    [field]: {
                        ...(prev[field] as Record<number, boolean>),
                        [id]: prevValue 
                    }
                    }));
                }
            });
            },
            [activeValue, inactiveValue, patchUpdate, switches]
        );



    return {
        switches,
        handleSwitchChange,
        patchUpdate
    };
};

export default useSwitch;
