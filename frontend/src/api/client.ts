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

export const apiOrigin = appConfig.VITE_API_BASE_URL.replace(/\/api\/v1\/?$/, '')

apiClient.interceptors.response.use(
  (response) => response,
  (error: unknown) => Promise.reject(error),
)
