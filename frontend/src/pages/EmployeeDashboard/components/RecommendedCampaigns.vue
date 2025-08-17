<template>
  <div class="bg-white border rounded-lg p-4">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-semibold">Recommended Campaigns</h3>
      <div class="flex gap-2" v-if="campaigns.length > 1">
        <button 
          class="px-3 py-1 border rounded hover:bg-gray-50 disabled:opacity-50"
          @click="prev" 
          :disabled="isLoading"
        >
          ‹
        </button>
        <span class="px-2 py-1 text-sm text-gray-500">{{ currentIndex + 1 }} / {{ campaigns.length }}</span>
        <button 
          class="px-3 py-1 border rounded hover:bg-gray-50 disabled:opacity-50"
          @click="next"
          :disabled="isLoading"
        >
          ›
        </button>
      </div>
    </div>

    <div v-if="isLoading" class="animate-pulse">
      <div class="w-full h-36 bg-gray-200 rounded-md mb-3"></div>
      <div class="h-4 bg-gray-200 rounded mb-2"></div>
      <div class="h-3 bg-gray-200 rounded w-3/4 mb-2"></div>
      <div class="h-3 bg-gray-200 rounded w-1/2"></div>
    </div>

    <div v-else-if="campaigns.length > 0" class="space-y-3">
      <div class="relative">
        <img 
          :src="currentCampaign.image_url || '/api/placeholder/400/200'" 
          :alt="currentCampaign.title"
          class="w-full h-36 object-cover rounded-md" 
        />
        <div class="absolute top-2 left-2 flex flex-wrap gap-1">
          <span 
            v-for="type in currentCampaign.recommendation_types"
            :key="type"
            :class="[
              'px-2 py-1 text-xs font-medium rounded text-white',
              getRecommendationBadgeColor(type)
            ]"
          >
            {{ getRecommendationLabel(type) }}
          </span>
        </div>
      </div>

      <div>
        <h4 class="font-medium text-gray-900 line-clamp-2">{{ currentCampaign.title }}</h4>
        <p class="text-sm text-gray-600 mt-1 line-clamp-2">{{ currentCampaign.summary }}</p>
      </div>

      <div class="space-y-2">
        <div class="flex justify-between text-sm">
          <span class="text-gray-600">{{ formatCurrency(currentCampaign.raised) }} raised</span>
          <span class="text-gray-600">{{ currentCampaign.progress_percentage }}%</span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-2">
          <div 
            class="bg-blue-600 h-2 rounded-full transition-all duration-500"
            :style="{ width: currentCampaign.progress_percentage + '%' }"
          ></div>
        </div>
        <div class="flex justify-between text-xs text-gray-500">
          <span>{{ currentCampaign.total_donors }} contributors</span>
          <span>{{ Math.floor(currentCampaign.days_left || 0) }} days remaining</span>
        </div>
      </div>

      <div class="flex gap-2">
        <Button 
          size="sm" 
          class="flex-1"
          @click="donateToCampaign"
        >
          Donate Now
        </Button>
        <Button 
          size="sm" 
          variant="outline" 
          class="flex-1"
          @click="openCampaignDetails"
        >
          Learn More
        </Button>
      </div>
    </div>

    <div v-else class="text-center py-8 text-gray-500">
      <p>No recommended campaigns available</p>
    </div>

    <!-- Campaign Detail Modal -->
    <CampaignDetailModal 
      :is-open="showDetailModal"
      :campaign="selectedCampaign"
      :loading="modalLoading"
      @close="closeDetailModal"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import Button from '@/components/ui/Button.vue'
import CampaignDetailModal from '@/components/ui/CampaignDetailModal.vue'
import { dashboardApi } from '@/services/api'

const router = useRouter()
const campaigns = ref<Array<{
  id: number
  title: string
  summary: string
  image_url: string
  goal_amount: number
  raised: number
  total_donors: number
  days_left: number
  progress_percentage: number
  recommendation_types: Array<'latest' | 'highest_raised' | 'department_favorite' | 'featured'>
}>>([])

const currentIndex = ref(0)
const isLoading = ref(true)
const showDetailModal = ref(false)
const selectedCampaign = ref<any>(null)
const modalLoading = ref(false)

const currentCampaign = computed(() => campaigns.value[currentIndex.value] || {})

function next() { 
  if (campaigns.value.length > 0) {
    currentIndex.value = (currentIndex.value + 1) % campaigns.value.length 
  }
}

function prev() { 
  if (campaigns.value.length > 0) {
    currentIndex.value = (currentIndex.value - 1 + campaigns.value.length) % campaigns.value.length 
  }
}

function formatCurrency(v: number): string { 
  if (v == null) return '-'
  if (v >= 1_000_000) return `$${(v/1_000_000).toFixed(1)}M`
  if (v >= 1_000) return `$${(v/1000).toFixed(1)}K`
  return `$${v.toLocaleString()}`
}

function getRecommendationLabel(type: string): string {
  switch (type) {
    case 'latest': return 'New'
    case 'highest_raised': return 'Top Funded'
    case 'department_favorite': return 'Dept. Favorite'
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
  if (currentCampaign.value.id) {
    router.push(`/donation-processing-interface/campaign/${currentCampaign.value.id}`)
  }
}

function openCampaignDetails() {
  selectedCampaign.value = currentCampaign.value
  showDetailModal.value = true
}

function closeDetailModal() {
  showDetailModal.value = false
  selectedCampaign.value = null
}

async function fetchRecommendedCampaigns() {
  isLoading.value = true
  
  try {
    const response = await dashboardApi.getRecommendedCampaigns()
    campaigns.value = response
    currentIndex.value = 0
    console.log('Recommended campaigns loaded:', response.length, 'campaigns')
  } catch (error) {
    console.error('Failed to fetch recommended campaigns:', error)
    campaigns.value = []
  } finally {
    isLoading.value = false
  }
}

onMounted(() => {
  fetchRecommendedCampaigns()
})
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>