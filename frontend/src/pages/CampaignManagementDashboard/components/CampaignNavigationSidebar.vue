
<template>
  <aside class="bg-white border rounded-lg p-3 space-y-3 h-max sticky top-20">
    <div class="text-sm text-gray-500 px-1">Your Campaigns</div>
    <ul class="space-y-1">
      <li v-for="c in campaigns" :key="c.id">
        <div 
          :class="['w-full rounded-md border flex items-center', selectedCampaign===c.id ? 'border-blue-500 bg-blue-50 shadow-sm' : 'border-gray-200']"
        >
          <!-- Main campaign button for selecting -->
          <button 
            @click="handleCampaignSelect(c)"
            :class="[
              'flex-1 text-left px-3 py-2 rounded-l-md transition-colors duration-200',
              selectedCampaign===c.id ? 'hover:bg-blue-100' : 'hover:bg-gray-50'
            ]"
          >
            <div 
              :class="[
                'font-medium',
                selectedCampaign===c.id ? 'text-blue-900' : 'text-gray-900'
              ]"
            >
              {{ c.title }}
            </div>
            <div 
              :class="[
                'text-xs',
                selectedCampaign===c.id ? 'text-blue-700' : 'text-gray-500'
              ]"
            >
              Raised {{ formatCurrency(c.raised) }} / {{ formatCurrency(c.goal) }}
            </div>
          </button>
          
          <!-- Expand icon button for opening modal -->
          <button 
            @click="handleExpandClick(c)"
            :class="[
              'px-2 py-2 rounded-r-md border-l flex-shrink-0 transition-colors duration-200',
              selectedCampaign===c.id 
                ? 'hover:bg-blue-100 border-blue-300' 
                : 'hover:bg-gray-100 border-gray-200'
            ]"
            title="Open campaign details"
          >
            <svg 
              :class="[
                'w-4 h-4',
                selectedCampaign===c.id ? 'text-blue-600' : 'text-gray-500'
              ]" 
              fill="none" 
              stroke="currentColor" 
              viewBox="0 0 24 24"
            >
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
            </svg>
          </button>
        </div>
      </li>
    </ul>
    <RouterLink to="/campaign-creation-wizard" class="block px-3 py-2 text-sm border rounded-md text-center hover:bg-gray-50">Create New Campaign</RouterLink>
  </aside>
</template>

<script setup lang="ts">
const props = defineProps<{ campaigns: any[], selectedCampaign: string }>()
const emit = defineEmits<{ (e: 'select', id: string): void, (e: 'openModal', campaign: any): void }>()

function formatCurrency(v: number) { 
  if (v == null) return '-'
  if (v >= 1_000_000) return `$${(v/1_000_000).toFixed(1)}M`
  if (v >= 1_000) return `$${(v/1000).toFixed(1)}K`
  return `$${v.toLocaleString()}`
}

function handleCampaignSelect(campaign: any) {
  // Only emit select event to show details in right panel
  emit('select', campaign.id)
}

function handleExpandClick(campaign: any) {
  // Only emit openModal event to show modal dialog
  emit('openModal', campaign)
}
</script>
