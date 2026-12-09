export type UserRole = 'ADMIN' | 'MANAGER'

export interface AuthUser { id: number; name: string; email: string; role: UserRole; agency_id: number | null; is_active: boolean }
