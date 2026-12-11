import { FormEvent, useState } from 'react'
import { BarChart3, Bot, ChevronRight, FileText, Flag, Map, Send, Sparkles } from 'lucide-react'
import { useNavigate } from 'react-router-dom'
import { apiClient } from '@/api/client'
import { useAuth } from '@/contexts/AuthContext'

const suggestions = [
  { icon: BarChart3, text: "Quel est notre chiffre d'affaires cette semaine ?" },
  { icon: Flag, text: 'Quels sont les cinq hôtels les plus réservés à Hammamet ?' },
  { icon: Sparkles, text: 'Compare les performances des fournisseurs.' },
  { icon: Send, text: "Affiche le taux d'annulation par canal." },
]

export function NewConversationPage() {
  const navigate = useNavigate()
  const { user } = useAuth()
  const [question, setQuestion] = useState('')
  const [submittedQuestion, setSubmittedQuestion] = useState<string | null>(null)
  const [sending, setSending] = useState(false)
  const [error, setError] = useState<string | null>(null)

  async function submit(event: FormEvent) {
    event.preventDefault()
    const value = question.trim()
    if (!value || sending) return
    setSubmittedQuestion(value)
    setQuestion('')
    setSending(true)
    setError(null)
    try {
      const response = await apiClient.post<{ data: { conversation_id: string } }>('/chat', {
        question: value,
        preferred_currency: 'TND',
        visualization: 'auto',
        include_trace: true,
      })
      navigate(`/chat/${response.data.data.conversation_id}`)
    } catch {
      setError('Le service IA est indisponible. Votre question est conservée, sans résultat métier fictif.')
    } finally {
      setSending(false)
    }
  }

  return <main className="conversation-page">
    <aside className="conversation-nav">
      <div className="mini-brand"><span><Sparkles size={12} /></span><strong>3T Copilot<small>Travel Intelligence</small></strong></div>
      <nav className="main-nav"><a href="/dashboard"><BarChart3 size={12} /> Vue d'ensemble</a><a className="active" href="/chat"><Bot size={13} /> Assistant IA</a><a href="#reports"><FileText size={12} /> Rapports Power BI</a><a href="#destinations"><Map size={12} /> Destinations</a></nav>
      <div className="readonly-badge">● &nbsp;Lecture seule · PostgreSQL</div>
      <p className="nav-quote">« Vos données. Vos décisions.<br />Votre prochain horizon. »</p>
    </aside>
    <aside className="history-panel">
      <div className="history-heading"><span>Historique</span></div>
      <button className="new-chat-button" type="button" onClick={() => { setQuestion(''); setSubmittedQuestion(null); setError(null) }}><Sparkles size={11} /> Nouvelle conversation</button>
      <p className="history-label">Session</p>
      <div className="history-item selected"><strong>{submittedQuestion ? 'Question en cours' : 'Nouvelle exploration'}</strong><span>{sending ? 'Analyse en cours…' : 'Question non envoyée'}</span></div>
      <div className="history-user"><span className="avatar">{user?.name.slice(0, 2).toUpperCase()}</span><strong>{user?.name}<small>{user?.role}</small></strong></div>
    </aside>
    <section className="chat-workspace">
      <header className="chat-header"><div><strong>Nouvelle conversation</strong><span>Copilot Travel BI</span></div><small>Données Laravel · Lecture seule</small></header>
      <div className="chat-content">
        {submittedQuestion && <div className="pending-message"><div className="pending-user-message">{submittedQuestion}<small>Message envoyé</small></div><div className="pending-assistant-message">{sending ? 'Analyse de votre question dans PostgreSQL et Ollama…' : 'La demande n’a pas pu être traitée.'}</div></div>}
        <div className="welcome-block"><div className="welcome-illustration"><div className="illustration-orbit" /><GlobeIcon /><span>✦</span></div><h1>Comment puis-je vous<br />aider aujourd'hui ?</h1><p>Posez une question métier en français pour analyser vos données touristiques.</p></div>
        <form className="question-box" onSubmit={submit}><textarea aria-label="Votre question" value={question} onChange={(event) => setQuestion(event.target.value)} placeholder="Posez une question sur votre chiffre d'affaires, vos hôtels ou vos fournisseurs..." /><div className="question-footer"><span>PostgreSQL BI</span><span>Analyse instantanée</span><button type="submit" disabled={sending}>{sending ? 'Analyse…' : 'Envoyer'} <Send size={11} /></button></div></form>
        {error && <p className="login-error" role="alert">{error}</p>}
        <p className="suggestions-label">Suggestions pour démarrer</p><div className="suggestions-grid">{suggestions.map(({ icon: Icon, text }) => <button key={text} className="suggestion-card" type="button" onClick={() => setQuestion(text)}><span><Icon size={12} /></span><strong>{text}</strong><ChevronRight size={10} /></button>)}</div>
      </div>
    </section>
  </main>
}

function GlobeIcon() { return <div className="globe-icon"><div /><i /><b /></div> }
