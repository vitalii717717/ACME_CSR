
<template>
  <div class="relative bg-white border rounded-lg overflow-hidden cursor-pointer hover:shadow-md transition-shadow" @click="openDetails">
    <!-- Status Stamp -->
    <div 
      v-if="isInactive" 
      :class="[
        'absolute top-2 right-2 z-10 text-white text-xs font-bold px-2 py-1 rounded-full transform rotate-12 shadow-md',
        campaign.status === 'disabled' ? 'bg-red-600' :
        campaign.status === 'paused' ? 'bg-yellow-600' : 'bg-red-600'
      ]"
    >
      {{ campaign.status === 'disabled' ? 'DISABLED' :
         campaign.status === 'paused' ? 'PAUSED' : 'FINISHED' }}
    </div>
    
    <div class="relative">
      <img :src="campaign.image" class="w-full h-36 object-cover" :class="{ 'opacity-60': isInactive }" />
      <!-- Overlay for inactive campaigns -->
      <div v-if="isInactive" class="absolute inset-0 bg-gray-900 bg-opacity-20"></div>
    </div>
    
    <div class="p-3 space-y-1">
      <div class="flex items-center justify-between">
        <h4 class="font-medium" :class="{ 'text-gray-500': isInactive }">{{ campaign.title }}</h4>
        <span class="text-xs px-2 py-0.5 rounded bg-gray-100" :class="{ 'bg-gray-200 text-gray-500': isInactive }">
          {{ campaign.category }}
        </span>
      </div>
      <div class="text-sm text-gray-600">
        Raised {{ formatCurrency(campaign.raised) }} of {{ formatCurrency(campaign.goal) }} · {{ timeLeftText }}
      </div>
      <div class="h-2 bg-gray-100 rounded">
        <div 
          class="h-2 rounded transition-colors" 
          :class="isInactive ? 'bg-gray-400' : 'bg-black'"
          :style="{ width: Math.min(100, Math.round((campaign.raised/campaign.goal)*100)) + '%' }"
        ></div>
      </div>
      <div class="pt-2">
        <button 
          :disabled="isInactive"
          :class="[
            'px-3 py-1.5 text-sm border rounded transition-colors',
            isInactive 
              ? 'bg-gray-100 text-gray-400 cursor-not-allowed border-gray-200' 
              : 'hover:bg-gray-50 border-gray-300'
          ]"
          @click.stop="goToDonate"
        >
          {{ statusText }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useRouter } from 'vue-router'

const props = defineProps<{ campaign:any, compact?: boolean }>()
const emit = defineEmits<{ openDetails: [campaign: any] }>()
const router = useRouter()

// Check if campaign has expired
const isExpired = computed(() => {
  if (!props.campaign.deadline) return false
  
  const deadline = new Date(props.campaign.deadline)
  const now = new Date()
  return now > deadline
})

// Check if campaign is inactive (disabled, paused, or expired)
const isInactive = computed(() => {
  return props.campaign.status === 'disabled' || 
         props.campaign.status === 'paused' || 
         isExpired.value
})

// Get status text for display
const statusText = computed(() => {
  if (props.campaign.status === 'disabled') return 'Campaign Disabled'
  if (props.campaign.status === 'paused') return 'Campaign Paused'
  if (isExpired.value) return 'Campaign Ended'
  return 'Donate'
})

// Dynamic time left text
const timeLeftText = computed(() => {
  if (props.campaign.status === 'disabled') return 'Owner deleted'
  if (props.campaign.status === 'paused') return 'Paused'
  if (isExpired.value) return 'Expired'
  
  const daysLeft = props.campaign.daysLeft
  if (daysLeft === null || daysLeft === undefined) return 'No deadline'
  if (daysLeft < 0) return 'Expired'
  if (daysLeft === 0) return 'Last day!'
  if (daysLeft === 1) return '1 day left'
  return `${Math.round(daysLeft)} days left`
})

function formatCurrency(v:number){ 
  if (v==null) return '-'
  if (v>=1_000_000) return `$${(v/1_000_000).toFixed(1)}M`
  if (v>=1_000) return `$${(v/1000).toFixed(1)}K`
  return `$${v.toLocaleString()}`
}

function openDetails() {
  emit('openDetails', props.campaign)
}

function goToDonate() {
  if (isInactive.value) return // Prevent navigation if inactive
  router.push(`/donation-processing-interface/campaign/${props.campaign.id}`)
}
</script>
