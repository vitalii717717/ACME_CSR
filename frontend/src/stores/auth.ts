
import { defineStore } from 'pinia'
import { authApi } from '@/services/api'

interface User {
  id: number
  name: string
  email: string
  department: string
  role: string
  status: string
  avatar?: string
  phone?: string
  employee_id?: string
  bio?: string
  created_at: string
  updated_at: string
}

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null as User | null,
    token: localStorage.getItem('auth_token') || null,
    isAuthenticated: false
  }),

  getters: {
    currentDepartment: (state) => state.user?.department || '',
    isAdmin: (state) => state.user?.role === 'SuperManager',
    isSuperManager: (state) => state.user?.role === 'SuperManager',
    isEmployee: (state) => state.user?.role === 'employee',
    isOwner: (state) => state.user?.role === 'Owner',
  },

  actions: {
    setUser(user: User) {
      this.user = user
      this.isAuthenticated = true
    },

    setToken(token: string) {
      this.token = token
      localStorage.setItem('auth_token', token)
    },

    async login(credentials: { email: string; password: string }) {
      console.log('Login attempt for:', credentials.email)
      const response = await authApi.login(credentials)
      console.log('Login response:', response)
      this.setUser(response.user)
      this.setToken(response.token)
      console.log('Auth state after login:', {
        user: this.user,
        token: this.token,
        isAuthenticated: this.isAuthenticated
      })
      return response
    },

    async register(userData: {
      name: string
      email: string
      password: string
      password_confirmation: string
      department?: string
    }) {
      console.log('Registration attempt for:', userData.email)
      const response = await authApi.register(userData)
      console.log('Registration response:', response)
      this.setUser(response.user)
      this.setToken(response.token)
      console.log('Auth state after registration:', {
        user: this.user,
        token: this.token,
        isAuthenticated: this.isAuthenticated
      })
      return response
    },

    async logout() {
      try {
        if (this.token) {
          await authApi.logout()
        }
      } catch (error) {
        console.error('Logout error:', error)
      } finally {
        this.clearAuth()
      }
    },

    clearAuth() {
      this.user = null
      this.token = null
      this.isAuthenticated = false
      localStorage.removeItem('auth_token')
      // Clear any other potential cached data
      sessionStorage.clear()
    },

    async checkAuth() {
      if (!this.token) {
        this.clearAuth()
        return false
      }

      try {
        const response = await authApi.getUser()
        this.setUser(response.user)
        return true
      } catch (error) {
        console.error('Auth check error:', error)
        this.clearAuth()
        return false
      }
    },

    async refreshUser() {
      if (!this.token || !this.isAuthenticated) {
        return false
      }

      try {
        const response = await authApi.getUser()
        this.setUser(response.user)
        return true
      } catch (error: any) {
        console.error('User refresh error:', error)
        
        // If user fetch fails, check if user still exists
        try {
          await authApi.checkUserExists()
          // User exists but can't get user data - probably a different auth issue
          this.clearAuth()
          return false
        } catch (checkError: any) {
          // Check if this specific error indicates user deletion
          if (checkError.message && checkError.message.includes('deleted')) {
            // User was deleted, trigger deletion event
            window.dispatchEvent(new CustomEvent('userDeleted', { 
              detail: { message: 'Your account has been deleted. You have been logged out.' } 
            }))
          } else {
            // Generic auth failure
            this.clearAuth()
          }
          return false
        }
      }
    },

    // Force clear all authentication data
    forceClearAuth() {
      console.log('Force clearing auth state')
      this.user = null
      this.token = null
      this.isAuthenticated = false
      localStorage.removeItem('auth_token')
      sessionStorage.clear()
      // Clear any potential cached data
      if (typeof window !== 'undefined') {
        // Clear any service worker caches if they exist
        if ('caches' in window) {
          caches.keys().then(names => {
            names.forEach(name => {
              caches.delete(name)
            })
          })
        }
      }
    },

    // Legacy methods for backward compatibility
    setDepartment(dep: string) {
      if (this.user) {
        this.user.department = dep
      }
    },

    setRole(role: string) {
      if (this.user) {
        this.user.role = role
      }
    },

    updateAvatar(avatarUrl: string) {
      if (this.user) {
        this.user.avatar = avatarUrl
      }
    }
  }
})
