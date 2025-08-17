<template>
  <header class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-3">
      <RouterLink to="/" class="flex items-center gap-2 font-semibold">
        <AppIcon name="Gem" class="w-5 h-5" />
        <span>ACME CSR Portal</span>
      </RouterLink>
      <div class="ml-auto flex items-center gap-2">
        <!-- User Menu -->
        <div class="relative ml-4">
          <div class="flex items-center gap-3">
            <RouterLink 
              to="/profile" 
              class="flex items-center gap-2 text-sm text-gray-700 hover:text-gray-900 transition-colors"
            >
              <div class="relative">
                <Avatar 
                  :src="authStore.user?.avatar" 
                  :name="authStore.user?.name || 'User'"
                  size="sm"
                />
                <!-- Notification badge -->
                <div 
                  v-if="authStore.user?.unread_notifications_count && authStore.user.unread_notifications_count > 0"
                  class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-bold animate-pulse"
                >
                  {{ authStore.user.unread_notifications_count > 99 ? '99+' : authStore.user.unread_notifications_count }}
                </div>
              </div>
              <div>
                <span class="font-medium">{{ authStore.user?.name }}</span>
                <span class="text-gray-500 ml-1">({{ authStore.user?.department }})</span>
              </div>
            </RouterLink>
            <button
              @click="refreshNotifications"
              :disabled="refreshingNotifications"
              class="p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors duration-200 disabled:opacity-50"
              title="Refresh notifications"
            >
              <svg 
                :class="['w-4 h-4', refreshingNotifications ? 'animate-spin' : '']" 
                fill="none" 
                stroke="currentColor" 
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
              </svg>
            </button>
            <button
              @click="handleLogout"
              :disabled="logoutLoading"
              class="px-3 py-2 text-sm text-red-600 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors duration-200 disabled:opacity-50"
            >
              {{ logoutLoading ? 'Logging out...' : 'Logout' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useToastStore } from '@/stores/toast'
import AppIcon from '@/components/AppIcon.vue'
import Avatar from '@/components/ui/Avatar.vue'

const router = useRouter()
const authStore = useAuthStore()
const toastStore = useToastStore()
const logoutLoading = ref(false)
const refreshingNotifications = ref(false)

const handleLogout = async () => {
  logoutLoading.value = true
  
  try {
    await authStore.logout()
            toastStore.success('Successfully logged out')
    router.push('/login')
  } catch (error: any) {
    console.error('Logout error:', error)
          toastStore.error('Logout failed. Please try again.')
  } finally {
    logoutLoading.value = false
  }
}

const refreshNotifications = async () => {
  refreshingNotifications.value = true
  
  try {
    await authStore.refreshUser()
    toastStore.success('Notifications refreshed')
  } catch (error: any) {
    console.error('Failed to refresh notifications:', error)
    toastStore.error('Failed to refresh notifications')
  } finally {
    refreshingNotifications.value = false
  }
}
</script>
