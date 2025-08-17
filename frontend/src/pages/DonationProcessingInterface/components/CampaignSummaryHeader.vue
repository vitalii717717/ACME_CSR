
<template>
  <div class="bg-white border rounded-lg p-4">
    <div class="flex items-start gap-4">
      <img :src="campaign.image" class="w-28 h-28 object-cover rounded-md" />
      <div class="flex-1">
        <h3 class="font-semibold">{{ campaign.title }}</h3>
        <div class="mt-2 h-2 bg-gray-100 rounded">
          <div class="h-2 bg-black rounded" :style="{ width: Math.min(100, (campaign.currentAmount/campaign.goalAmount)*100) + '%' }"></div>
        </div>
        <div class="mt-2 text-sm text-gray-600">
          Raised {{ formatCurrency(campaign.currentAmount) }} of {{ formatCurrency(campaign.goalAmount) }} · Match {{ campaign.matchPercentage }}%
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
const props = defineProps<{ campaign:any }>()
function formatCurrency(v:number){ 
  if (v==null) return '-'
  if (v>=1_000_000) return `$${(v/1_000_000).toFixed(1)}M`
  if (v>=1_000) return `$${(v/1000).toFixed(1)}K`
  return `$${v.toLocaleString()}`
}
</script>
