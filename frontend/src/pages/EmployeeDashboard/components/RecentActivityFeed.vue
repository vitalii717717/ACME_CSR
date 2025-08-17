
<template>
  <div class="bg-white border rounded-lg p-4">
    <div class="mb-4">
      <div class="flex items-center justify-between mb-3">
        <h3 class="font-semibold">Recent Activity</h3>
        
        <!-- Activity Scope Toggle -->
        <div class="flex items-center gap-2">
          <span class="text-sm text-gray-600">Show:</span>
          <div class="relative inline-flex bg-gray-200 rounded-lg p-1">
            <button
              @click="activityScope = 'all'"
              :class="[
                'px-3 py-1 text-sm font-medium rounded-md transition-all duration-200',
                activityScope === 'all'
                  ? 'bg-white text-gray-900 shadow-sm'
                  : 'text-gray-600 hover:text-gray-900'
              ]"
            >
              All
            </button>
            <button
              @click="activityScope = 'me'"
              :class="[
                'px-3 py-1 text-sm font-medium rounded-md transition-all duration-200',
                activityScope === 'me'
                  ? 'bg-white text-gray-900 shadow-sm'
                  : 'text-gray-600 hover:text-gray-900'
              ]"
            >
              Me
            </button>
          </div>
        </div>
      </div>
      
      <!-- Filter Buttons -->
      <div class="flex gap-2 flex-wrap">
        <button 
          v-for="filterOption in filterOptions"
          :key="filterOption.value"
          @click="filter = filterOption.value"
          :class="[
            'flex items-center gap-2 px-3 py-2 text-sm rounded-md transition-colors',
            filter === filterOption.value 
              ? 'bg-blue-100 text-blue-700 border border-blue-200' 
              : 'bg-gray-50 text-gray-700 border border-gray-200 hover:bg-gray-100'
          ]"
        >
          <span v-html="filterOption.icon" class="w-4 h-4"></span>
          {{ filterOption.label }}
        </button>
      </div>
    </div>
    <div v-if="loading" class="flex items-center justify-center py-8">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>
    <ul v-else class="space-y-3">
      <li v-for="activity in filteredActivities" :key="activity.id" class="flex items-start gap-3">
        <div class="flex-shrink-0">
          <Avatar 
            :src="activity.user_avatar"
            :name="activity.user_name || 'Unknown User'"
            size="sm"
          />
        </div>
        <div class="flex-1 min-w-0">
          <div class="text-sm font-medium text-gray-900">{{ activity.title }}</div>
          <div class="text-sm text-gray-600 mt-1">{{ activity.description }}</div>
          <div class="text-xs text-gray-500 mt-1">{{ formatTime(activity.time) }}</div>
        </div>
        <div v-if="activity.amount" class="flex-shrink-0 text-sm font-medium text-green-600">
          {{ formatCurrency(activity.amount) }}
        </div>
      </li>
    </ul>
    
    <div v-if="!loading && filteredActivities.length === 0" class="text-center py-8 text-gray-500">
      <p>No {{ getEmptyStateMessage() }} activities found</p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue'
import { useAuthStore } from '@/stores/auth'
import Avatar from '@/components/ui/Avatar.vue'

const props = defineProps<{ activities: any[], loading?: boolean }>()

const emit = defineEmits<{
  (e: 'scope-changed', scope: 'all' | 'me'): void
}>()

const filter = ref('all')
const activityScope = ref('all')

const authStore = useAuthStore()

// Watch for scope changes and emit to parent
watch(activityScope, (newScope) => {
  emit('scope-changed', newScope)
})

// Filter options with icons
const filterOptions = [
  {
    value: 'all',
    label: 'All Activity',
    icon: `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
    </svg>` // impulse/lightning icon
  },
  {
    value: 'donations',
    label: 'Donations',
    icon: `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
    </svg>` // heart icon
  },
  {
    value: 'campaigns',
    label: 'Campaigns',
    icon: `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path>
    </svg>` // microphone/audio icon
  },
  {
    value: 'achievements',
    label: 'Achievements',
    icon: `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
    </svg>` // medal/badge icon
  }
]

// Filtered activities based on selected activity type only
// Scope filtering (all vs me) should be handled by the backend
const filteredActivities = computed(() => {
  let activities = props.activities || []
  
  // Filter by activity type only
  if (filter.value !== 'all') {
    activities = activities.filter(activity => activity.type === filter.value)
  }
  
  return activities
})

// Get activity icon based on type
function getActivityIcon(type: string): string {
  switch (type) {
    case 'donations':
      return `<svg fill="currentColor" viewBox="0 0 24 24">
        <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
      </svg>`
    case 'campaigns':
      return `<svg fill="currentColor" viewBox="0 0 24 24">
        <path d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path>
      </svg>`
    case 'achievements':
      return `<svg fill="currentColor" viewBox="0 0 24 24">
        <path d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
      </svg>`
    default:
      return `<svg fill="currentColor" viewBox="0 0 24 24">
        <path d="M13 10V3L4 14h7v7l9-11h-7z"></path>
      </svg>`
  }
}

// Get background color for activity icon
function getActivityIconBg(type: string): string {
  switch (type) {
    case 'donations':
      return 'bg-red-500'
    case 'campaigns':
      return 'bg-blue-500'
    case 'achievements':
      return 'bg-yellow-500'
    default:
      return 'bg-gray-500'
  }
}

// Format currency
function formatCurrency(value: number): string {
  if (value == null) return '-'
  if (value >= 1_000_000) return `$${(value/1_000_000).toFixed(1)}M`
  if (value >= 1_000) return `$${(value/1000).toFixed(1)}K`
  return `$${value.toLocaleString()}`
}

// Format time
function formatTime(timeString: string): string {
  if (!timeString) return ''
  
  const now = new Date()
  const activityTime = new Date(timeString)
  const diffMs = now.getTime() - activityTime.getTime()
  const diffMinutes = Math.floor(diffMs / (1000 * 60))
  const diffHours = Math.floor(diffMinutes / 60)
  const diffDays = Math.floor(diffHours / 24)
  
  if (diffMinutes < 1) return 'Just now'
  if (diffMinutes < 60) return `${diffMinutes}m ago`
  if (diffHours < 24) return `${diffHours}h ago`
  if (diffDays < 7) return `${diffDays}d ago`
  
  return activityTime.toLocaleDateString('en-US', { 
    month: 'short', 
    day: 'numeric',
    year: activityTime.getFullYear() !== now.getFullYear() ? 'numeric' : undefined
  })
}

// Get empty state message based on current filters
function getEmptyStateMessage(): string {
  const scopeText = activityScope.value === 'me' ? 'your' : ''
  const filterText = filter.value === 'all' ? '' : filter.value
  
  if (scopeText && filterText) {
    return `${scopeText} ${filterText}`
  } else if (scopeText) {
    return scopeText
  } else if (filterText) {
    return filterText
  } else {
    return ''
  }
}
</script>
