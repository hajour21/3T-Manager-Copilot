import { z } from 'zod'

const envSchema = z.object({
  VITE_APP_NAME: z.string().default('3T Manager Copilot'),
  VITE_API_BASE_URL: z.string().url().default('http://localhost:8000/api/v1'),
  VITE_API_TIMEOUT_MS: z.coerce.number().int().positive().default(120000),
})

export const appConfig = envSchema.parse(import.meta.env)
