import { create, type StateCreator } from 'zustand'
import type { IUser } from '@/types'
import { persist, createJSONStorage } from 'zustand/middleware'
type AuthState = {
  accessToken: string | null
  expiresAt: number | null
  issuaAt: number | null
  user: IUser | null

  setAuth: (accessToken: string, expiresAt: number, user: IUser) => void
  clearAuth: () => void
  isAuthenticated: () => boolean
}

export const createAuthSlice: StateCreator<AuthState> = (set, get) => ({
  accessToken: null,
  expiresAt: null,
  issuaAt: Date.now(),
  user: null,

  setAuth: (accessToken, expiresAt, user) => {
    set({
      accessToken,
      expiresAt,
      user,
      issuaAt: Date.now(),
    })
  },

  clearAuth: () => {
    set({
      accessToken: null,
      expiresAt: null,
      user: null,
      issuaAt: null,
    })
  },

  isAuthenticated: () => {
    const { accessToken, expiresAt, issuaAt } = get()
    if (!accessToken || !expiresAt || !issuaAt) return false

    const currentTime = Date.now()
    const expiryTime = issuaAt + expiresAt * 1000

    return currentTime < expiryTime
  },
})

const PersistOptions = {
  name: 'auth-persist',
  storage: createJSONStorage(() => localStorage),
}

export const useAuth = create<AuthState>()(
  persist(createAuthSlice, PersistOptions)
)
