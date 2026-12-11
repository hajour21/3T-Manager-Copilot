import axios from 'axios'
import { appConfig } from '@/config/env'

export const apiClient = axios.create({
  baseURL: appConfig.VITE_API_BASE_URL,
  timeout: appConfig.VITE_API_TIMEOUT_MS,
  headers: { Accept: 'application/json' },
  withCredentials: true,
  withXSRFToken: true,
  xsrfCookieName: 'XSRF-TOKEN',
  xsrfHeaderName: 'X-XSRF-TOKEN',
})

// Axios ne lit pas systématiquement le cookie XSRF lorsque l'application est
// servie depuis un autre port. Laravel/Sanctum exige pourtant le token courant
// après chaque renouvellement de session. On le recopie donc explicitement
// avant chaque requête mutante.
apiClient.interceptors.request.use((config) => {
  if (typeof document !== 'undefined' && config.method && ['post', 'put', 'patch', 'delete'].includes(config.method.toLowerCase())) {
    const cookie = document.cookie.split('; ').find((entry) => entry.startsWith('XSRF-TOKEN='))
    if (cookie) {
      const token = decodeURIComponent(cookie.slice('XSRF-TOKEN='.length))
      config.headers.set('X-XSRF-TOKEN', token)
    }
  }
  return config
})

export const apiOrigin = appConfig.VITE_API_BASE_URL.replace(/\/api\/v1\/?$/, '')

apiClient.interceptors.response.use(
  (response) => response,
  (error: unknown) => Promise.reject(error),
)
