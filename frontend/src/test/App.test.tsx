import { render, screen, waitFor } from '@testing-library/react'
import { describe, expect, it } from 'vitest'
import { App } from '@/App'
import { AppProviders } from '@/providers/AppProviders'

describe('frontend login', () => {
  it('renders the Stitch login screen', () => {
    render(<App />, { wrapper: AppProviders })
    expect(screen.getByRole('heading', { name: /heureux de vous retrouver/i })).toBeInTheDocument()
    expect(screen.getByRole('button', { name: /se connecter/i })).toBeInTheDocument()
  })

  it('redirects protected routes when unauthenticated', async () => {
    window.history.pushState({}, '', '/chat')
    render(<App />, { wrapper: AppProviders })
    await waitFor(() => expect(screen.getByRole('heading', { name: /heureux de vous retrouver/i })).toBeInTheDocument())
  })
})
