import { useAuthStore } from '@/stores/auth'
import { useToastStore } from '@/stores/toast'

export interface UserPermissions {
  canCreateCampaigns: boolean
  canDonate: boolean
  canManageCampaigns: boolean
  isSuspended: boolean
  suspensionMessage?: string
}

export function useUserPermissions(): UserPermissions {
  const authStore = useAuthStore()
  const user = authStore.user
  
  const isSuspended = user?.status?.toLowerCase() === 'suspended'
  
  return {
    canCreateCampaigns: !isSuspended,
    canDonate: !isSuspended,
    canManageCampaigns: !isSuspended,
    isSuspended,
    suspensionMessage: isSuspended ? 'Your account is currently suspended. You cannot create campaigns or make donations.' : undefined
  }
}

export function checkSuspensionAndWarn(action: 'campaign' | 'donation'): boolean {
  const permissions = useUserPermissions()
  const toastStore = useToastStore()
  
  if (permissions.isSuspended) {
    const actionText = action === 'campaign' ? 'create campaigns' : 'make donations'
    toastStore.error(`Account suspended: You cannot ${actionText} while your account is suspended. Check your profile for more details.`)
    return false
  }
  
  return true
}

export function redirectIfSuspended(router: any, action: 'campaign' | 'donation'): boolean {
  if (!checkSuspensionAndWarn(action)) {
    router.push('/profile')
    return true
  }
  return false
}