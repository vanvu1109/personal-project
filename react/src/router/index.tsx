import { createBrowserRouter } from "react-router-dom";
import Login from "@/pages/auth";
import { NoRequiredAuth, RequireAuth } from "@/guard/auth.guard";
import DashBoard from "@/pages/dashboard";
import AppLayout from "@/components/app-layout";
import { userRoute } from "./api/user.route";

const router = createBrowserRouter([
  {
    path: "/admin",
    element: (
      <NoRequiredAuth>
        <Login />
      </NoRequiredAuth>
    ),
  },
  {
    path: "/",
    element: (
      <RequireAuth>
        <AppLayout/>
      </RequireAuth>
    ),
    children: [
      {
        index: true,
        path: "/dashboard",
        element: <DashBoard />,
      },
      ...userRoute
    ],
  },
]);

export default router;
