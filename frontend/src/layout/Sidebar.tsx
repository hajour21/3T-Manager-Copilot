import { BarChart3, Bot, LogOut, Menu, ShieldCheck, UserCircle } from 'lucide-react'
import { NavLink } from 'react-router-dom'
import { useAuth } from '@/contexts/AuthContext'

interface SidebarProps { open: boolean; onClose: () => void; collapsed: boolean; onToggle: () => void }

export function Sidebar({ open, onClose, collapsed, onToggle }: SidebarProps) {
  const { user, logout } = useAuth()
  const links = [
    { to: '/dashboard', label: "Vue d’ensemble", icon: BarChart3 },
    { to: '/assistant', label: 'Assistant IA', icon: Bot },
    { to: '/profile', label: 'Mon profil', icon: UserCircle },
    ...(user?.role === 'ADMIN' ? [{ to: '/admin/users', label: 'Administration', icon: ShieldCheck }] : []),
  ]

  return <>
    {open && <button className="layout-overlay" aria-label="Fermer le menu" onClick={onClose} />}
    <aside className={`app-sidebar ${collapsed ? 'is-collapsed' : ''} ${open ? 'is-open' : ''}`}>
      <div className="app-brand"><span>✦</span>{!collapsed && <strong>3T Copilot<small>Technology · Travel · Tourism</small></strong>}</div>
      <button className="sidebar-toggle" type="button" onClick={onToggle} aria-label="Réduire le menu"><Menu size={14} /></button>
      <nav className="app-nav" aria-label="Navigation principale">
        {links.map(({ to, label, icon: Icon }) => <NavLink key={to} to={to} onClick={onClose} className={({ isActive }) => isActive ? 'active' : ''}><Icon size={14} /><span>{label}</span></NavLink>)}
      </nav>
      <div className="app-sidebar-footer"><span>● Lecture seule · PostgreSQL</span><button type="button" onClick={() => void logout()}><LogOut size={13} />{!collapsed && 'Déconnexion'}</button></div>
    </aside>
  </>
}
