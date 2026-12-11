import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom'
import { LoginPage } from '@/pages/LoginPage'
import { NewConversationPage } from '@/pages/NewConversationPage'
import { ConversationDetailPage } from '@/pages/ConversationDetailPage'
import { ClarificationPage } from '@/pages/ClarificationPage'
import { DashboardPage } from '@/pages/DashboardPage'
import { ConversationStatesPage } from '@/pages/ConversationStatesPage'
import { ProtectedRoute } from '@/routes/ProtectedRoute'
import { AdminUsersPage } from '@/pages/AdminUsersPage'
import { ConversationPage } from '@/pages/ConversationPage'
import { AppLayout } from '@/layout/AppLayout'
import { ProfilePage } from '@/pages/ProfilePage'
import { NotFoundPage } from '@/pages/NotFoundPage'

export function AppRouter() {
  return (
    <BrowserRouter future={{ v7_startTransition: true, v7_relativeSplatPath: true }}>
      <Routes>
        <Route path="/" element={<LoginPage />} />
        <Route path="/login" element={<LoginPage />} />
        <Route element={<ProtectedRoute />}>
          <Route element={<AppLayout />}>
          <Route path="/chat" element={<NewConversationPage />} />
          <Route path="/chat/demo" element={<ConversationDetailPage />} />
          <Route path="/chat/clarification" element={<ClarificationPage />} />
          <Route path="/chat/:id" element={<ConversationPage />} />
          <Route path="/assistant" element={<NewConversationPage />} />
          <Route path="/assistant/:conversationId" element={<ConversationPage />} />
          <Route path="/dashboard" element={<DashboardPage />} />
          <Route path="/chat/states" element={<ConversationStatesPage />} />
          <Route path="/profile" element={<ProfilePage />} />
          </Route>
        </Route>
        <Route element={<ProtectedRoute role="ADMIN" />}><Route element={<AppLayout />}><Route path="/admin/users" element={<AdminUsersPage />} /></Route></Route>
        <Route path="/404" element={<NotFoundPage />} />
        <Route path="*" element={<Navigate to="/404" replace />} />
      </Routes>
    </BrowserRouter>
  )
}
