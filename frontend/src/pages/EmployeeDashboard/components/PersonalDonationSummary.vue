
<template>
  <div class="bg-white border rounded-lg p-4 space-y-4">
    <h3 class="font-semibold">Personal Impact</h3>
    <div v-if="loading" class="flex items-center justify-center py-8">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>
    <div v-else class="grid grid-cols-2 gap-3">
      <!-- 1. Total Contribution -->
      <div class="border rounded-lg p-3 space-y-1">
        <div class="text-xs text-gray-500 font-medium">Total Contribution</div>
        <div class="text-lg font-semibold">{{ formatCurrency(impactData.totalContribution) }}</div>
        <div class="text-xs text-green-600">+{{ impactData.yearOverYearGrowth }}% vs last year</div>
      </div>

      <!-- 2. Campaigns Supported -->
      <div class="border rounded-lg p-3 space-y-1">
        <div class="text-xs text-gray-500 font-medium">Campaigns Supported</div>
        <div class="text-lg font-semibold">{{ impactData.campaignsSupported }}</div>
        <div class="text-xs text-blue-600">{{ impactData.activeCampaigns }} still active</div>
      </div>

      <!-- 3. Impact Score -->
      <div class="border rounded-lg p-3 space-y-1">
        <div class="text-xs text-gray-500 font-medium">Impact Score</div>
        <div class="text-lg font-semibold">{{ impactData.followers }}</div>
        <div class="text-xs text-purple-600">+{{ impactData.newFollowersThisMonth }} this month</div>
      </div>

      <!-- 4. Achievement -->
      <div class="border rounded-lg p-3 space-y-1">
        <div class="text-xs text-gray-500 font-medium">Achievement</div>
        <div class="text-lg font-semibold">{{ impactData.badges }} badges</div>
        <div class="text-xs text-orange-600">Level {{ impactData.level }}</div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'

const props = defineProps<{ donationData:any, loading?: boolean }>()

// Transform donation data into impact data
const impactData = computed(() => ({
  // 1. Total Contribution
  totalContribution: props.donationData?.ytdContributions || 0,
  yearOverYearGrowth: props.donationData?.ytdGrowth || 0,
  
  // 2. Campaigns Supported  
  campaignsSupported: (props.donationData?.recurringDonations || 0) + (props.donationData?.oneTimeDonations || 0),
  activeCampaigns: props.donationData?.pendingDonations || 0,
  
  // 3. Impact Score (placeholder data for now)
  followers: 247, // Will be implemented later
  newFollowersThisMonth: 12, // Will be implemented later
  
  // 4. Achievement (placeholder data for now)
  badges: 8, // Will be implemented later  
  level: 3 // Will be implemented later
}))

function formatCurrency(v:number){ 
  if (v==null) return '-'
  return `$${v.toLocaleString()}`
}
</script>

