import { FormEvent, useEffect, useState } from 'react'
import { ShieldCheck, UserPlus } from 'lucide-react'
import { apiClient } from '@/api/client'
import { useAuth } from '@/contexts/AuthContext'

type ManagedUser = { id: number; name: string; email: string; role: 'ADMIN' | 'MANAGER'; agency_id: number | null; is_active: boolean }
type Agency = { id: number; nom: string; ville: string }

export function AdminUsersPage() {
  const { user, logout } = useAuth()
  const [users, setUsers] = useState<ManagedUser[]>([])
  const [agencies, setAgencies] = useState<Agency[]>([])
  const [name, setName] = useState('')
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [role, setRole] = useState<'ADMIN' | 'MANAGER'>('MANAGER')
  const [agencyId, setAgencyId] = useState('')
  const [error, setError] = useState<string | null>(null)

  async function loadUsers() {
    const response = await apiClient.get<{ data: { items: ManagedUser[] } }>('/admin/users')
    setUsers(response.data.data.items)
  }

  async function loadAgencies() {
    const response = await apiClient.get<{ data: { items: Agency[] } }>('/admin/agencies')
    setAgencies(response.data.data.items)
  }

  useEffect(() => { void Promise.all([loadUsers(), loadAgencies()]).catch(() => setError('Impossible de charger les comptes et les agences.')) }, [])

  async function createUser(event: FormEvent<HTMLFormElement>) {
    event.preventDefault(); setError(null)
    try {
      await apiClient.post('/admin/users', { name, email, password, role, agency_id: role === 'MANAGER' ? Number(agencyId) : null })
      setName(''); setEmail(''); setPassword(''); setAgencyId(''); await loadUsers()
    } catch { setError('Création refusée. Vérifiez le rôle, l’agence et le mot de passe.') }
  }

  async function toggle(userToUpdate: ManagedUser) {
    setError(null)
    try { await apiClient.patch(`/admin/users/${userToUpdate.id}/status`, { is_active: !userToUpdate.is_active }); await loadUsers() } catch { setError('Le statut n’a pas pu être modifié.') }
  }

  return <main className="admin-page"><header className="admin-header"><div><span className="admin-kicker"><ShieldCheck size={13} /> Administration</span><h1>Comptes et accès</h1><p>Gérez les accès ADMIN et MANAGER sans exposer les données métier.</p></div><button className="admin-secondary" onClick={() => void logout()}>Se déconnecter</button></header><div className="admin-grid"><section className="admin-card"><h2><UserPlus size={15} /> Créer un compte</h2><form className="admin-form" onSubmit={createUser}><label>Nom<input required value={name} onChange={(event) => setName(event.target.value)} /></label><label>E-mail<input required type="email" value={email} onChange={(event) => setEmail(event.target.value)} /></label><label>Rôle<select value={role} onChange={(event) => setRole(event.target.value as 'ADMIN' | 'MANAGER')}><option value="MANAGER">MANAGER</option><option value="ADMIN">ADMIN</option></select></label>{role === 'MANAGER' && <label>Agence<select required value={agencyId} onChange={(event) => setAgencyId(event.target.value)}><option value="">Sélectionner une agence</option>{agencies.map((agency) => <option value={agency.id} key={agency.id}>{agency.nom} — {agency.ville}</option>)}</select></label>}<label>Mot de passe<input required minLength={12} type="password" value={password} onChange={(event) => setPassword(event.target.value)} /></label><button className="admin-primary" type="submit">Créer le compte</button></form></section><section className="admin-card"><div className="admin-card-heading"><h2>Comptes existants</h2><span>{user?.name}</span></div>{error && <p className="admin-error" role="alert">{error}</p>}<div className="admin-users">{users.map((managedUser) => <div className="admin-user-row" key={managedUser.id}><div><strong>{managedUser.name}</strong><small>{managedUser.email} · {managedUser.role}{managedUser.agency_id ? ` · Agence ${managedUser.agency_id}` : ''}</small></div><button className={managedUser.is_active ? 'status-active' : 'status-inactive'} onClick={() => void toggle(managedUser)} disabled={managedUser.id === user?.id}>{managedUser.is_active ? 'Actif' : 'Désactivé'}</button></div>)}</div></section></div></main>
}
