import { Link } from 'react-router-dom'

export function NotFoundPage() { return <section className="status-page"><strong>404</strong><h1>Page introuvable</h1><p>Cette page n’existe pas dans le périmètre actuel de 3T Copilot.</p><Link to="/dashboard">Retour au tableau de bord</Link></section> }
