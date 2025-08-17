<template>
  <div v-if="isOpen" class="fixed inset-0 z-50 flex items-center justify-center">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black bg-opacity-50 backdrop-blur-sm" @click="$emit('close')"></div>
    
    <!-- Modal -->
    <div class="relative bg-white rounded-lg shadow-xl max-w-4xl w-full mx-4 max-h-[90vh] overflow-hidden">
      <!-- Header -->
      <div class="flex items-center justify-between p-6 border-b">
        <h2 class="text-xl font-semibold">{{ campaign?.title || 'Campaign Details' }}</h2>
        <button 
          @click="$emit('close')"
          class="text-gray-400 hover:text-gray-600 transition-colors"
        >
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      
      <!-- Content -->
      <div class="overflow-y-auto max-h-[calc(90vh-140px)]">
        <div class="p-6">
          <!-- Loading State -->
          <div v-if="loading" class="flex items-center justify-center py-12">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
            <span class="ml-2 text-gray-600">Loading campaign details...</span>
          </div>
          
          <!-- Campaign Content -->
          <div v-else>
            <!-- Campaign Cover Image -->
            <div class="mb-6">
              <div v-if="campaign?.image_url" class="relative">
                <img 
                  :src="campaign.image_url" 
                  :alt="campaign?.title"
                  class="w-full h-64 object-cover rounded-lg"
                />
              </div>
              <div v-else class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                <div class="text-gray-500">No cover image</div>
              </div>
            </div>
          
            <!-- Campaign Details -->
            <div class="grid gap-6 lg:grid-cols-3 mb-6">
              <!-- Left Section: Summary and Description -->
              <div class="lg:col-span-2 space-y-4">
                <div>
                  <h3 class="text-lg font-semibold mb-3">About This Campaign</h3>
                  <p class="text-gray-700 leading-relaxed">
                    {{ campaign?.summary || 'No summary available' }}
                  </p>
                </div>
                
                <div v-if="campaign?.description">
                  <h3 class="text-lg font-semibold mb-3">Details</h3>
                  <div class="text-gray-700 leading-relaxed whitespace-pre-wrap">
                    {{ campaign.description }}
                  </div>
                </div>
              </div>
              
              <!-- Right Section: Campaign Stats -->
              <div class="space-y-4">
                <!-- Progress Section -->
                <div class="bg-gray-50 rounded-lg p-4">
                  <h4 class="font-semibold mb-3">Progress</h4>
                  <div class="space-y-3">
                    <div class="flex justify-between">
                      <span class="text-sm text-gray-600">Goal</span>
                      <span class="font-medium">{{ formatCurrency(campaign?.goal_amount) }}</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="text-sm text-gray-600">Raised</span>
                      <span class="font-medium">{{ formatCurrency(campaign?.raised) }}</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="text-sm text-gray-600">Contributors</span>
                      <span class="font-medium">{{ campaign?.total_donors || 0 }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                      <div 
                        class="bg-blue-600 h-3 rounded-full transition-all duration-300"
                        :style="{ width: `${Math.min(100, campaign?.progress_percentage || 0)}%` }"
                      ></div>
                    </div>
                    <div class="text-center text-sm text-gray-600">
                      {{ Math.round(campaign?.progress_percentage || 0) }}% funded
                    </div>
                  </div>
                </div>
                
                <!-- Campaign Info -->
                <div class="bg-gray-50 rounded-lg p-4">
                  <h4 class="font-semibold mb-3">Campaign Details</h4>
                  <div class="space-y-3">
                    <div class="flex justify-between">
                      <span class="text-sm text-gray-600">Category</span>
                      <span class="font-medium">{{ campaign?.category || 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="text-sm text-gray-600">Department</span>
                      <span class="font-medium">{{ campaign?.department || 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="text-sm text-gray-600">Days Remaining</span>
                      <span class="font-medium">{{ Math.floor(campaign?.days_left || 0) }} days</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="text-sm text-gray-600">Created</span>
                      <span class="font-medium">{{ formatDate(campaign?.created_at) }}</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="text-sm text-gray-600">End Date</span>
                      <span class="font-medium">{{ formatDate(campaign?.ends_at) || 'No end date' }}</span>
                    </div>
                  </div>
                </div>

                <!-- Recommendation Badges -->
                <div v-if="campaign?.recommendation_types?.length" class="bg-gray-50 rounded-lg p-4">
                  <h4 class="font-semibold mb-3">Why This Campaign?</h4>
                  <div class="flex flex-wrap gap-2">
                    <span 
                      v-for="type in campaign.recommendation_types"
                      :key="type"
                      :class="[
                        'px-3 py-1 text-xs font-medium rounded-full text-white',
                        getRecommendationBadgeColor(type)
                      ]"
                    >
                      {{ getRecommendationLabel(type) }}
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Footer Actions -->
      <div class="border-t p-6 bg-gray-50">
        <div class="flex justify-end gap-3">
          <button 
            @click="$emit('close')"
            class="px-4 py-2 text-sm border border-gray-300 rounded-md hover:bg-gray-100 transition-colors"
          >
            Close
          </button>
          <button 
            @click="donateToCampaign"
            class="px-6 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors"
          >
            Donate Now
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { useRouter } from 'vue-router'

const props = defineProps<{
  isOpen: boolean
  campaign: any
  loading?: boolean
}>()

const emit = defineEmits<{
  (e: 'close'): void
}>()

const router = useRouter()

function formatCurrency(value: number): string {
  if (value == null) return '-'
  if (value >= 1_000_000) return `$${(value/1_000_000).toFixed(1)}M`
  if (value >= 1_000) return `$${(value/1000).toFixed(1)}K`
  return `$${value.toLocaleString()}`
}

function formatDate(dateString: string): string {
  if (!dateString) return '-'
  const date = new Date(dateString)
  return date.toLocaleDateString('en-US', { 
    year: 'numeric', 
    month: 'short', 
    day: 'numeric' 
  })
}

function getRecommendationLabel(type: string): string {
  switch (type) {
    case 'latest': return 'New Campaign'
    case 'highest_raised': return 'Top Funded'
    case 'department_favorite': return 'Department Favorite'
    case 'featured': return 'Featured'
    default: return 'Recommended'
  }
}

function getRecommendationBadgeColor(type: string): string {
  switch (type) {
    case 'latest': return 'bg-green-500'
    case 'highest_raised': return 'bg-orange-500'
    case 'department_favorite': return 'bg-blue-500'
    case 'featured': return 'bg-purple-500'
    default: return 'bg-gray-500'
  }
}

function donateToCampaign() {
  if (props.campaign?.id) {
    emit('close')
    router.push(`/donation-processing-interface/campaign/${props.campaign.id}`)
  }
}
</script>