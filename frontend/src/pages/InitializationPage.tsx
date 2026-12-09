import { appConfig } from '@/config/env'

export function InitializationPage() {
  return (
    <main className="min-h-screen p-8">
      <h1 className="text-2xl font-semibold">{appConfig.VITE_APP_NAME}</h1>
      <p className="mt-3">Le frontend est initialisé. Les écrans métier seront intégrés après validation des références Google Stitch.</p>
    </main>
  )
}
