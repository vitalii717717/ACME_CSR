import { computed, watch } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useToastStore } from '@/stores/toast'

export function useSuspensionGuard() {
  const authStore = useAuthStore()
  const router = useRouter()
  const toastStore = useToastStore()

  const isSuspended = computed(() => {
    return authStore.user?.status?.toLowerCase() === 'suspended'
  })

  const checkSuspensionBeforeAction = (actionName: string = 'action'): boolean => {
    if (isSuspended.value) {
      toastStore.error(`Account suspended: You cannot ${actionName} while your account is suspended. Please check your profile for details.`)
      router.push('/profile')
      return false
    }
    return true
  }

  const blockIfSuspended = (actionName: string = 'perform this action') => {
    if (!checkSuspensionBeforeAction(actionName)) {
      throw new Error('Action blocked: User is suspended')
    }
  }

  // Watch for real-time suspension changes
  watch(isSuspended, (suspended, wasSuspended) => {
    if (suspended && !wasSuspended) {
      // User just got suspended while using the app
      const currentRoute = router.currentRoute.value.path
      
      // Check if they're on a restricted page
      const restrictedRoutes = [
        '/campaign-creation-wizard',
        '/donation-processing-interface'
      ]
      
      const isOnRestrictedPage = restrictedRoutes.some(route => 
        currentRoute.startsWith(route)
      )
      
      if (isOnRestrictedPage) {
        toastStore.error('Your account has been suspended. You\'ve been redirected to your profile.')
        router.push('/profile')
      }
    }
  })

  return {
    isSuspended,
    checkSuspensionBeforeAction,
    blockIfSuspended
  }
}