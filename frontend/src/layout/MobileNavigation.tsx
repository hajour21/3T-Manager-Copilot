import { BarChart3, Bot, UserCircle } from 'lucide-react'
import { NavLink } from 'react-router-dom'

export function MobileNavigation() {
  return <nav className="mobile-navigation" aria-label="Navigation mobile"><NavLink to="/dashboard"><BarChart3 size={16} /><span>Accueil</span></NavLink><NavLink to="/assistant"><Bot size={16} /><span>Assistant</span></NavLink><NavLink to="/profile"><UserCircle size={16} /><span>Profil</span></NavLink></nav>
}
