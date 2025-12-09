import { Navigate } from "react-router-dom";
import { useAuth } from "@/store/auth.store";

interface IProps {
  children: React.ReactElement;
}

export const RequireAuth = ({ children }: IProps) => {
  const isAuthenticated = useAuth((s) => s.isAuthenticated);
  const accessToken = useAuth((s) => s.accessToken);

  if (!isAuthenticated() || !accessToken) { 
    return <Navigate to="/admin" replace />;
  }

  return children;
};

export const NoRequiredAuth = ({ children }: IProps) => { 
  const isAuthenticated = useAuth((state) => state.isAuthenticated);
  const accessToken = useAuth((state) => state.accessToken);

  if (isAuthenticated() && accessToken) {
    return <Navigate to="/dashboard" replace />;
  }

  return children;
};
