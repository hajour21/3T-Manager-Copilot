import { Navigate, Outlet } from 'react-router-dom'
import { useAuth } from '@/contexts/AuthContext'
import type { UserRole } from '@/types/auth'

export function ProtectedRoute({ role }: { role?: UserRole }) { const { user, loading } = useAuth(); if (loading) return <main className="auth-loading">Vérification de la session...</main>; if (!user) return <Navigate to="/" replace />; if (role && user.role !== role) return <Navigate to="/dashboard" replace />; return <Outlet /> }
