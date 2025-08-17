import { ref, onMounted, onUnmounted } from 'vue'
import { useAuthStore } from '@/stores/auth'

export function useNotificationPolling(intervalMs: number = 15000) { // Check every 15 seconds
  const authStore = useAuthStore()
  const isPolling = ref(false)
  let pollInterval: NodeJS.Timeout | null = null

  const startPolling = () => {
    if (isPolling.value || !authStore.isAuthenticated) return
    
    isPolling.value = true
    
    pollInterval = setInterval(async () => {
      if (!authStore.isAuthenticated) {
        stopPolling()
        return
      }
      
      try {
        await authStore.refreshUser()
      } catch (error) {
        console.error('Failed to refresh user data:', error)
      }
    }, intervalMs)
  }

  const stopPolling = () => {
    if (pollInterval) {
      clearInterval(pollInterval)
      pollInterval = null
    }
    isPolling.value = false
  }

  // Auto-start polling when user is authenticated
  onMounted(() => {
    if (authStore.isAuthenticated) {
      startPolling()
    }
  })

  // Cleanup on unmount
  onUnmounted(() => {
    stopPolling()
  })

  return {
    isPolling,
    startPolling,
    stopPolling
  }
}