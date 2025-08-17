
<template>
  <div class="fixed z-[60] top-3 right-3 space-y-2">
    <div 
      v-for="t in toasts" 
      :key="t.id" 
      class="min-w-[300px] max-w-[400px] rounded-lg px-4 py-3 shadow-lg border-l-4 transition-all duration-300 ease-in-out"
      :class="getToastClasses(t.type)"
    >
      <div class="flex items-start justify-between">
        <div class="flex-1">
          <div class="font-medium" :class="getTitleClasses(t.type)">{{ t.title }}</div>
          <div v-if="t.message" class="text-sm mt-1" :class="getMessageClasses(t.type)">{{ t.message }}</div>
        </div>
        <button 
          @click="remove(t.id)" 
          class="ml-3 text-gray-400 hover:text-gray-600 transition-colors"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useToastStore } from '@/stores/toast'

const toastStore = useToastStore()
const toasts = computed(() => toastStore.toasts)
const remove = toastStore.remove

const getToastClasses = (type: string) => {
  switch (type) {
    case 'error':
      return 'bg-red-50 border-red-500 text-red-800'
    case 'success':
      return 'bg-green-50 border-green-500 text-green-800'
    case 'warning':
      return 'bg-yellow-50 border-yellow-500 text-yellow-800'
    case 'info':
    default:
      return 'bg-blue-50 border-blue-500 text-blue-800'
  }
}

const getTitleClasses = (type: string) => {
  switch (type) {
    case 'error':
      return 'text-red-900'
    case 'success':
      return 'text-green-900'
    case 'warning':
      return 'text-yellow-900'
    case 'info':
    default:
      return 'text-blue-900'
  }
}

const getMessageClasses = (type: string) => {
  switch (type) {
    case 'error':
      return 'text-red-700'
    case 'success':
      return 'text-green-700'
    case 'warning':
      return 'text-yellow-700'
    case 'info':
    default:
      return 'text-blue-700'
  }
}
</script>

<style scoped>
/* Toast animations are handled by the transition-all duration-300 classes */
</style>
