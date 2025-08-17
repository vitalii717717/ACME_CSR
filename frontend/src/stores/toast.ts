
import { defineStore } from 'pinia'

type ToastType = 'success' | 'error' | 'warning' | 'info'
type Toast = { 
  id: string
  title: string
  message?: string
  type: ToastType
}

export const useToastStore = defineStore('toast', {
  state: () => ({ toasts: [] as Toast[] }),
  actions: {
    push(title: string, type: ToastType = 'info', message?: string) {
      const t = { id: crypto.randomUUID(), title, message, type }
      this.toasts.push(t)
      // Show errors for 3 seconds, others for 3.5 seconds
      const duration = type === 'error' ? 3000 : 3500
      setTimeout(() => {
        this.remove(t.id)
      }, duration)
    },
    
    success(title: string, message?: string) {
      this.push(title, 'success', message)
    },
    
    error(title: string, message?: string) {
      this.push(title, 'error', message)
    },
    
    warning(title: string, message?: string) {
      this.push(title, 'warning', message)
    },
    
    info(title: string, message?: string) {
      this.push(title, 'info', message)
    },
    
    remove(id: string) { 
      this.toasts = this.toasts.filter(t => t.id !== id) 
    }
  }
})
