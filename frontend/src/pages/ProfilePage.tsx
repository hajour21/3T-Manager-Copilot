import { Mail, ShieldCheck, UserCircle } from 'lucide-react'
import { useAuth } from '@/contexts/AuthContext'

export function ProfilePage() {
  const { user } = useAuth()
  return <section className="profile-page"><div className="profile-card"><UserCircle size={42} /><div><span className="profile-kicker">Compte connecté</span><h1>{user?.name}</h1><p><Mail size={14} /> {user?.email}</p><p><ShieldCheck size={14} /> Rôle : {user?.role}</p></div></div><div className="profile-note">Votre périmètre d’accès est calculé par le serveur Laravel. Les données métier restent en lecture seule.</div></section>
}
