import { z } from 'zod'

const envSchema = z.object({
  VITE_APP_NAME: z.string().default('3T Manager Copilot'),
  // En production Docker, l'API passe par Nginx sur la même origine.
  // Une URL relative évite les erreurs CORS/CSRF entre localhost et 127.0.0.1.
  VITE_API_BASE_URL: z.string().refine((value) => value.startsWith('/') || URL.canParse(value), 'URL API invalide').default('/api/v1'),
  VITE_API_TIMEOUT_MS: z.coerce.number().int().positive().default(120000),
})

export const appConfig = envSchema.parse(import.meta.env)
