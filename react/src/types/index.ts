import type React from "react";
import { type TFilter } from "@/config/const";
export interface IApi {
    status: boolean;
    code: number;
    message: string
    timestamp: string
}
export interface IApiOk<T> extends IApi{
    data: T
}
export interface IApiError<E> extends IApi{
    error: E
}
export interface IApiMessage extends IApi{
    message: string
}

export interface TLoginReponse {
    accessToken: string;
    tokenType: string; // Bearer type
    expiresAt : string;
    user: IUser
}

export interface IUser {
    id: number;
    name: string;
    email: string;
    createdAt: string;
    updatedAt: string;
}

export interface IUserCataLogue extends BaseObject {
    id: number;
    name: string;
    canonical: string;
    description: string;
}

export type IProcessEntity<P> = {
    [key in keyof P]: string[];
}

export type TColum = {
    key: string;
    label: string | React.ReactNode   ;
    clasName?: string
}

export type TLink = {
    active : boolean;
    label: string;
    url: null | string
}

export type TPaginate<T> = {
    data: T[];
    links: TLink[];
    current_page: number;
    per_page: number;
    total: number;
    [key: string]: unknown
}

interface baseConfig {
    module: string,
    route: string
}

export interface TPageConfig <T> extends baseConfig {
    title : string,
    description : string,
    filters: TFilter[],
    colums: TColum[],
    fields: (keyof T)[],
}

export interface TCrudConfig extends baseConfig {
    module : string,
}

interface BaseObject {
    createdAt: string;
    updatedAt: string;
    publish: number
}

export interface Permission extends BaseObject {
    id: number;
    name: string;
    module: string;
}