
import type { ReactNode } from 'react';
import { Navigate, useLocation } from 'react-router-dom';

interface ProtectedRouteProps {
  children: ReactNode;
}

const ProtectedRoute: React.FC<ProtectedRouteProps> = ({ children }) => {
  const token = localStorage.getItem('token');
  const location = useLocation();

  if (!token) {
    return <Navigate to="/home" replace />;
  }

  const savedUser = localStorage.getItem('user');
  const user = savedUser ? JSON.parse(savedUser) : null;

  if (
    user?.wajib_ganti_password &&
    location.pathname !== '/ganti-password'
  ) {
    return <Navigate to="/ganti-password" replace />;
  }

  if (
    !user?.wajib_ganti_password &&
    location.pathname === '/ganti-password'
  ) {
    return <Navigate to="/menu" replace />;
  }

  return <>{children}</>;
};

export default ProtectedRoute;