import { Menu, UserCircle } from 'lucide-react'
import { Link } from 'react-router-dom'
import { useAuth } from '@/contexts/AuthContext'

export function Header({ onMenu }: { onMenu: () => void }) {
  const { user } = useAuth()
  return <header className="app-header"><button className="mobile-menu-button" type="button" onClick={onMenu} aria-label="Ouvrir le menu"><Menu size={18} /></button><div><strong>3T Manager Copilot</strong><span>Plateforme d’aide à la décision touristique</span></div><Link to="/profile" className="header-user"><UserCircle size={17} /><span>{user?.name}<small>{user?.role}</small></span></Link></header>
}
