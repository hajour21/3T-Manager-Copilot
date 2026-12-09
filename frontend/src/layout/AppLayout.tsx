import { useState, type PropsWithChildren } from 'react'
import { Outlet } from 'react-router-dom'
import { Breadcrumbs } from '@/layout/Breadcrumbs'
import { Header } from '@/layout/Header'
import { PageContainer } from '@/layout/PageContainer'
import { Sidebar } from '@/layout/Sidebar'
import { MobileNavigation } from '@/layout/MobileNavigation'

export function AppLayout({ children }: PropsWithChildren) {
  const [menuOpen, setMenuOpen] = useState(false)
  const [collapsed, setCollapsed] = useState(false)
  return <div className={`app-layout ${collapsed ? 'sidebar-collapsed' : ''}`}><Sidebar open={menuOpen} onClose={() => setMenuOpen(false)} collapsed={collapsed} onToggle={() => setCollapsed((value) => !value)} /><div className="app-layout-body"><Header onMenu={() => setMenuOpen(true)} /><Breadcrumbs /><PageContainer>{children ?? <Outlet />}</PageContainer><MobileNavigation /></div></div>
}
