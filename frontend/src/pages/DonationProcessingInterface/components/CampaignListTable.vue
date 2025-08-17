<template>
  <div class="bg-white border rounded-lg overflow-hidden">
    <div class="px-6 py-4 border-b bg-gray-50">
      <h3 class="text-lg font-semibold">Available Campaigns for Donation</h3>
      <p class="text-sm text-gray-600 mt-1">Choose a campaign to support with your donation</p>
    </div>
    
    <!-- Loading State -->
    <div v-if="loading" class="flex items-center justify-center py-12">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      <span class="ml-2 text-gray-600">Loading campaigns...</span>
    </div>
    
    <!-- Empty State -->
    <div v-else-if="campaigns.length === 0" class="text-center py-12">
      <div class="text-gray-500">
        <p class="text-lg mb-2">No campaigns available</p>
        <p class="text-sm">There are currently no active campaigns accepting donations.</p>
      </div>
    </div>
    
    <!-- Campaigns Table -->
    <div v-else class="overflow-x-auto">
      <table class="w-full">
        <thead class="bg-gray-50 border-b">
          <tr>
            <th 
              class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer relative overflow-hidden group"
              @click="sort('title')"
            >
              <div class="relative z-10 group-hover:text-white transition-colors duration-300">Campaign</div>
              <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-blue-500 transform -translate-x-full transition-transform duration-300 ease-out group-hover:translate-x-0"></div>
            </th>
            <th 
              class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer relative overflow-hidden group"
              @click="sort('category')"
            >
              <div class="relative z-10 group-hover:text-white transition-colors duration-300">Category</div>
              <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-blue-500 transform -translate-x-full transition-transform duration-300 ease-out group-hover:translate-x-0"></div>
            </th>
            <th 
              class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer relative overflow-hidden group"
              @click="sort('department')"
            >
              <div class="relative z-10 group-hover:text-white transition-colors duration-300">Dept</div>
              <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-blue-500 transform -translate-x-full transition-transform duration-300 ease-out group-hover:translate-x-0"></div>
            </th>
            <th 
              class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer relative overflow-hidden group"
              @click="sort('goal')"
            >
              <div class="relative z-10 group-hover:text-white transition-colors duration-300">Goal</div>
              <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-blue-500 transform -translate-x-full transition-transform duration-300 ease-out group-hover:translate-x-0"></div>
            </th>
            <th 
              class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer relative overflow-hidden group"
              @click="sort('raised')"
            >
              <div class="relative z-10 group-hover:text-white transition-colors duration-300">Raised</div>
              <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-blue-500 transform -translate-x-full transition-transform duration-300 ease-out group-hover:translate-x-0"></div>
            </th>
            <th 
              class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer relative overflow-hidden group"
              @click="sort('progress')"
            >
              <div class="relative z-10 group-hover:text-white transition-colors duration-300">Progress</div>
              <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-blue-500 transform -translate-x-full transition-transform duration-300 ease-out group-hover:translate-x-0"></div>
            </th>
            <th 
              class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer relative overflow-hidden group"
              @click="sort('timeLeft')"
            >
              <div class="relative z-10 group-hover:text-white transition-colors duration-300">Time Left</div>
              <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-blue-500 transform -translate-x-full transition-transform duration-300 ease-out group-hover:translate-x-0"></div>
            </th>
            <th 
              class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer relative overflow-hidden group"
              @click="sort('status')"
            >
              <div class="relative z-10 group-hover:text-white transition-colors duration-300">Action</div>
              <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-blue-500 transform -translate-x-full transition-transform duration-300 ease-out group-hover:translate-x-0"></div>
            </th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr v-for="campaign in paginatedCampaigns" :key="campaign.id" class="hover:bg-gray-50 transition-colors">
            <!-- Campaign Info -->
            <td class="px-4 py-3 whitespace-nowrap">
              <div class="flex items-center">
                <div class="flex-shrink-0 h-10 w-10">
                  <img 
                    :src="campaign.image || 'https://images.unsplash.com/photo-1497486751825-1233686d5d80?w=100&h=100&fit=crop'" 
                    :alt="campaign.title"
                    class="h-10 w-10 rounded-lg object-cover"
                  />
                </div>
                <div class="ml-3 min-w-0 flex-1">
                  <div class="text-sm font-medium text-gray-900 truncate" :title="campaign.title">
                    {{ campaign.title }}
                  </div>
                  <div class="text-xs text-gray-500 truncate" :title="campaign.ownerName">
                    {{ campaign.ownerName }}
                  </div>
                </div>
              </div>
            </td>
            
            <!-- Category -->
            <td class="px-3 py-3 whitespace-nowrap">
              <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                {{ campaign.category }}
              </span>
            </td>
            
            <!-- Department -->
            <td class="px-3 py-3 whitespace-nowrap text-sm text-gray-900">
              <div class="truncate max-w-24" :title="campaign.department">
                {{ campaign.department }}
              </div>
            </td>
            
            <!-- Goal -->
            <td class="px-3 py-3 whitespace-nowrap text-sm text-gray-900 text-right">
              {{ formatCurrency(campaign.goal) }}
            </td>
            
            <!-- Raised -->
            <td class="px-3 py-3 whitespace-nowrap text-sm text-gray-900 text-right">
              {{ formatCurrency(campaign.raised) }}
            </td>
            
            <!-- Progress -->
            <td class="px-3 py-3 whitespace-nowrap">
              <div class="flex items-center">
                <div class="w-12 bg-gray-200 rounded-full h-2">
                  <div 
                    class="bg-green-600 h-2 rounded-full transition-all duration-300" 
                    :style="{ width: `${Math.min(100, (campaign.raised / campaign.goal) * 100)}%` }"
                  ></div>
                </div>
                <span class="ml-1 text-xs text-gray-600 w-8 text-right">
                  {{ Math.round((campaign.raised / campaign.goal) * 100) }}%
                </span>
              </div>
            </td>
            
            <!-- Time Left -->
            <td class="px-3 py-3 whitespace-nowrap text-sm">
              <span v-if="isExpired(campaign)" class="text-red-600 font-medium text-xs">Expired</span>
              <span v-else-if="campaign.daysLeft === null" class="text-gray-500 text-xs">No limit</span>
              <span v-else-if="campaign.daysLeft < 1" class="text-orange-600 font-medium text-xs">Last day!</span>
              <span v-else-if="campaign.daysLeft <= 7" class="text-orange-600 font-medium text-xs">
                {{ Math.round(campaign.daysLeft) }}d left
              </span>
              <span v-else class="text-gray-900 text-xs">{{ Math.round(campaign.daysLeft) }}d left</span>
            </td>
            
            <!-- Donate Button -->
            <td class="px-3 py-3 whitespace-nowrap text-right">
              <button
                :disabled="isExpired(campaign)"
                :class="[
                  'px-3 py-1.5 rounded-md text-xs font-medium transition-colors',
                  isExpired(campaign)
                    ? 'bg-gray-100 text-gray-400 cursor-not-allowed'
                    : 'bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2'
                ]"
                @click="navigateToCampaign(campaign)"
              >
                {{ isExpired(campaign) ? 'Ended' : 'Donate' }}
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div v-if="totalPages > 1" class="px-6 py-4 border-t bg-gray-50">
      <div class="flex items-center justify-between">
        <div class="text-sm text-gray-600">
          Showing {{ (currentPage - 1) * itemsPerPage + 1 }} to {{ Math.min(currentPage * itemsPerPage, sortedCampaigns.length) }} of {{ sortedCampaigns.length }} campaigns
        </div>
        <div class="flex items-center gap-2">
          <button
            @click="prevPage"
            :disabled="!hasPrevPage"
            class="px-3 py-2 text-sm border rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
          >
            Previous
          </button>
          
          <!-- Page numbers -->
          <div class="flex items-center gap-1">
            <button
              v-for="page in Math.min(5, totalPages)"
              :key="page"
              @click="goToPage(page)"
              :class="[
                'px-3 py-2 text-sm border rounded-lg transition-colors',
                currentPage === page
                  ? 'bg-blue-600 text-white border-blue-600'
                  : 'hover:bg-gray-50'
              ]"
            >
              {{ page }}
            </button>
            <span v-if="totalPages > 5" class="px-2 text-gray-500">...</span>
          </div>
          
          <button
            @click="nextPage"
            :disabled="!hasNextPage"
            class="px-3 py-2 text-sm border rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
          >
            Next
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'

const props = defineProps<{
  campaigns: any[]
  loading?: boolean
}>()

const emit = defineEmits<{
  selectCampaign: [campaign: any]
}>()

const router = useRouter()

// Sorting state
const sortField = ref<string>('')
const sortDirection = ref<'asc' | 'desc'>('asc')

// Pagination state
const currentPage = ref(1)
const itemsPerPage = 10

// Computed sorted campaigns
const sortedCampaigns = computed(() => {
  if (!sortField.value) return props.campaigns
  
  const sorted = [...props.campaigns].sort((a, b) => {
    let aValue: any
    let bValue: any
    
    switch (sortField.value) {
      case 'title':
        aValue = a.title?.toLowerCase() || ''
        bValue = b.title?.toLowerCase() || ''
        break
      case 'category':
        aValue = a.category?.toLowerCase() || ''
        bValue = b.category?.toLowerCase() || ''
        break
      case 'department':
        aValue = a.department?.toLowerCase() || ''
        bValue = b.department?.toLowerCase() || ''
        break
      case 'goal':
        aValue = a.goal || 0
        bValue = b.goal || 0
        break
      case 'raised':
        aValue = a.raised || 0
        bValue = b.raised || 0
        break
      case 'progress':
        aValue = (a.raised || 0) / (a.goal || 1) * 100
        bValue = (b.raised || 0) / (b.goal || 1) * 100
        break
      case 'timeLeft':
        // Handle expired campaigns (put them at the end when sorting by time)
        const aExpired = isExpired(a)
        const bExpired = isExpired(b)
        
        if (aExpired && !bExpired) return 1
        if (!aExpired && bExpired) return -1
        if (aExpired && bExpired) return 0
        
        aValue = a.daysLeft != null ? a.daysLeft : 999999
        bValue = b.daysLeft != null ? b.daysLeft : 999999
        break
      case 'status':
        // Sort by donation possibility: donable first, then ended
        const aCanDonate = !isExpired(a)
        const bCanDonate = !isExpired(b)
        
        // Convert to numbers for sorting: donable = 1, ended = 0
        aValue = aCanDonate ? 1 : 0
        bValue = bCanDonate ? 1 : 0
        break
      default:
        return 0
    }
    
    if (aValue < bValue) return sortDirection.value === 'asc' ? -1 : 1
    if (aValue > bValue) return sortDirection.value === 'asc' ? 1 : -1
    return 0
  })
  
  return sorted
})

// Computed paginated campaigns
const paginatedCampaigns = computed(() => {
  const startIndex = (currentPage.value - 1) * itemsPerPage
  const endIndex = startIndex + itemsPerPage
  return sortedCampaigns.value.slice(startIndex, endIndex)
})

// Computed pagination info
const totalPages = computed(() => Math.ceil(sortedCampaigns.value.length / itemsPerPage))
const hasNextPage = computed(() => currentPage.value < totalPages.value)
const hasPrevPage = computed(() => currentPage.value > 1)

// Sorting function
function sort(field: string) {
  if (sortField.value === field) {
    // Toggle direction if same field
    sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc'
  } else {
    // New field, start with ascending
    sortField.value = field
    sortDirection.value = 'asc'
  }
  // Don't reset page - keep current page when sorting
}

// Pagination functions
function nextPage() {
  if (hasNextPage.value) {
    currentPage.value++
  }
}

function prevPage() {
  if (hasPrevPage.value) {
    currentPage.value--
  }
}

function goToPage(page: number) {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page
  }
}

function formatCurrency(amount: number): string {
  if (amount == null) return '$0'
  if (amount >= 1_000_000) return `$${(amount / 1_000_000).toFixed(1)}M`
  if (amount >= 1_000) return `$${(amount / 1_000).toFixed(1)}K`
  return `$${amount.toLocaleString()}`
}

function isExpired(campaign: any): boolean {
  if (!campaign.deadline) return false
  return new Date() > new Date(campaign.deadline)
}

function navigateToCampaign(campaign: any) {
  if (isExpired(campaign)) return // Don't navigate for expired campaigns
  
  router.push(`/donation-processing-interface/campaign/${campaign.id}`)
}
</script>