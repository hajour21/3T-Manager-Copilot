import { ChevronRight } from 'lucide-react'
import { Link, useLocation } from 'react-router-dom'

export function Breadcrumbs() {
  const location = useLocation()
  const label = location.pathname.startsWith('/admin') ? 'Administration' : location.pathname.startsWith('/profile') ? 'Mon profil' : location.pathname.startsWith('/assistant') ? 'Assistant IA' : 'Vue d’ensemble'
  return <div className="app-breadcrumbs"><Link to="/dashboard">Accueil</Link><ChevronRight size={12} /><span>{label}</span></div>
}
