
<template>
  <div id="app">
    <!-- Show main layout for authenticated users -->
    <div v-if="authStore.isAuthenticated" class="min-h-screen">
      <!-- Fixed Sidebar -->
      <aside class="fixed top-0 left-0 z-40 w-64 h-screen border-r bg-white hidden md:block">
        <Sidebar />
      </aside>
      
      <!-- Main Content Area -->
      <div class="md:ml-64">
        <Header />
        <main class="max-w-7xl mx-auto w-full px-4 py-6">
          <RouterView />
        </main>
      </div>
      
      <!-- Mobile Sidebar Overlay (for future mobile support) -->
      <div class="md:hidden">
        <div class="bg-white border-r">
          <Sidebar />
        </div>
      </div>
    </div>

    <!-- Show router view directly for auth pages -->
    <RouterView v-else />
    
    <!-- Toast notifications -->
    <Toast />
  </div>
</template>

<script setup lang="ts">
import { watch, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useNotificationPolling } from '@/composables/useNotificationPolling'
import { useToastStore } from '@/stores/toast'
import Header from '@/components/ui/Header.vue'
import Sidebar from '@/components/ui/Sidebar.vue'
import Toast from '@/components/ui/Toast.vue'

const authStore = useAuthStore()
const toastStore = useToastStore()
const router = useRouter()
const { startPolling, stopPolling } = useNotificationPolling()

// Start/stop polling based on authentication status
watch(() => authStore.isAuthenticated, (isAuth) => {
  if (isAuth) {
    startPolling()
  } else {
    stopPolling()
  }
}, { immediate: true })

// Global suspension event handler
const handleUserSuspended = (event: CustomEvent) => {
  toastStore.error(event.detail.message || 'Your account has been suspended')
  
  // Redirect to profile if on restricted page
  const currentPath = router.currentRoute.value.path
  const restrictedPaths = ['/campaign-creation-wizard', '/donation-processing-interface']
  
  if (restrictedPaths.some(path => currentPath.startsWith(path))) {
    router.push('/profile')
  }
}

// Global user deleted event handler
const handleUserDeleted = (event: CustomEvent) => {
  toastStore.error(event.detail.message || 'Your account has been deleted')
  
  // Force logout and redirect to login
  authStore.clearAuth()
  router.push('/login')
}

onMounted(() => {
  window.addEventListener('userSuspended', handleUserSuspended as EventListener)
  window.addEventListener('userDeleted', handleUserDeleted as EventListener)
})

onUnmounted(() => {
  window.removeEventListener('userSuspended', handleUserSuspended as EventListener)
  window.removeEventListener('userDeleted', handleUserDeleted as EventListener)
})
</script>
