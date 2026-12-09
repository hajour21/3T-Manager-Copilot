import { Component, type ErrorInfo, type PropsWithChildren, type ReactNode } from 'react'

interface State { error: Error | null }

export class AppErrorBoundary extends Component<PropsWithChildren, State> {
  state: State = { error: null }

  static getDerivedStateFromError(error: Error): State { return { error } }

  componentDidCatch(error: Error, info: ErrorInfo) { console.error('Erreur d’affichage 3T Manager Copilot', error, info) }

  render(): ReactNode {
    if (!this.state.error) return this.props.children
    return <main className="app-error"><h1>Le frontend n’a pas pu s’afficher</h1><p>Actualisez la page. Si le problème persiste, redémarrez Vite.</p><pre>{this.state.error.message}</pre><button type="button" onClick={() => window.location.reload()}>Actualiser</button></main>
  }
}
