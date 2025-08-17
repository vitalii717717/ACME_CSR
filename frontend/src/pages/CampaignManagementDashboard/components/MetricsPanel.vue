
<template>
  <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <Metric label="Total Raised" :value="formatCurrency(campaign?.raised)" :sub="`of ${formatCurrency(campaign?.goal)} goal`" trend="+12.5%" up />
    <Metric label="Contributors" :value="campaign?.contributors" sub="unique donors" trend="+3.1%" up />
    <Metric label="Avg Donation" :value="formatCurrency((campaign?.raised ?? 0) / Math.max(1,(campaign?.contributors ?? 1)) )" sub="per donor" trend="-0.8%" />
    <div class="bg-white border rounded-lg p-4">
      <div class="text-xs text-gray-500 mb-1">Status</div>
      <div class="text-xl font-semibold flex items-center gap-2">
        <span 
          :class="[
            'px-2 py-1 text-sm rounded-full',
            campaign?.status === 'deleted' 
              ? 'bg-red-100 text-red-700' 
              : campaign?.status === 'disabled'
              ? 'bg-red-100 text-red-700'
              : campaign?.status === 'paused'
              ? 'bg-yellow-100 text-yellow-700'
              : campaign?.status === 'active'
              ? 'bg-green-100 text-green-700'
              : 'bg-gray-100 text-gray-700'
          ]"
        >
          {{ campaign?.status?.toUpperCase() || 'UNKNOWN' }}
        </span>
      </div>
      <div class="text-xs text-gray-500">
        {{ campaign?.status === 'deleted' ? 'campaign removed' : 
           campaign?.status === 'disabled' ? 'owner account deleted' : 'current state' }}
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import Metric from '@/components/ui/Metric.vue'

defineProps<{ campaign: any }>()

function formatCurrency(v: number) { 
  if (v == null) return '-'
  if (v >= 1_000_000) return `$${(v/1_000_000).toFixed(1)}M`
  if (v >= 1_000) return `$${(v/1000).toFixed(1)}K`
  return `$${v.toLocaleString()}`
}
</script>
