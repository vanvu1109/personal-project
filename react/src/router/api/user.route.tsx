    import type { RouteObject } from "react-router-dom";
    import UserCatalogueIndex from "@/pages/user/user_catalogue";
    import UserCatalogueSave from "@/pages/user/user_catalogue/save";

    export const userRoute: RouteObject[] = [
        {
            path: "/user_catalogue",
            element: <UserCatalogueIndex />
        },
        {
            path: "/user_catalogue/create",
            element: <UserCatalogueSave/>
        },
        {
            path: "/user_catalogue/edit/:id",
            element: <UserCatalogueSave/>
        }
    ];