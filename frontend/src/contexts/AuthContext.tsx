import { createContext, useContext, useEffect, useMemo, useState, type PropsWithChildren } from 'react'
import axios from 'axios'
import { apiClient, apiOrigin } from '@/api/client'
import type { AuthUser } from '@/types/auth'

interface AuthContextValue { user: AuthUser | null; loading: boolean; error: string | null; login: (email: string, password: string) => Promise<void>; logout: () => Promise<void>; refresh: () => Promise<void> }
const AuthContext = createContext<AuthContextValue | undefined>(undefined)

function xsrfTokenFromCookie(): string | undefined {
  const entry = document.cookie.split('; ').find((value) => value.startsWith('XSRF-TOKEN='))
  return entry ? decodeURIComponent(entry.slice('XSRF-TOKEN='.length)) : undefined
}

export function AuthProvider({ children }: PropsWithChildren) {
  const [user, setUser] = useState<AuthUser | null>(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState<string | null>(null)
  const refresh = async () => {
    try {
      // La vérification de session ne doit jamais laisser toute l'application
      // figée pendant le délai global des requêtes IA.
      const response = await apiClient.get<{ data: { user: AuthUser } }>('/auth/me', { timeout: 8000 })
      setUser(response.data.data.user)
    } catch {
      setUser(null)
    } finally {
      setLoading(false)
    }
  }
  useEffect(() => { void refresh() }, [])
  const value = useMemo<AuthContextValue>(() => ({ user, loading, error,
    login: async (email, password) => {
      setError(null)
      try {
        await axios.get(`${apiOrigin}/sanctum/csrf-cookie`, { withCredentials: true })
        const xsrfToken = xsrfTokenFromCookie()
        const response = await apiClient.post<{ data: { user: AuthUser } }>('/auth/login', { email, password }, { timeout: 15000, headers: xsrfToken ? { 'X-XSRF-TOKEN': xsrfToken } : undefined })
        setUser(response.data.data.user)
      } catch (cause) {
        const message = axios.isAxiosError(cause) ? cause.response?.data?.error?.message : null
        const finalMessage = message || 'Impossible de se connecter au service d’authentification.'
        setError(finalMessage)
        throw new Error(finalMessage)
      }
    },
    logout: async () => { await apiClient.post('/auth/logout'); setUser(null) }, refresh,
  }), [error, loading, user])
  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>
}

export function useAuth(): AuthContextValue { const context = useContext(AuthContext); if (!context) throw new Error('useAuth doit être utilisé dans AuthProvider.'); return context }
