<template>
  <div class="bg-white border rounded-lg">
    <div class="p-4 border-b">
      <h3 class="font-semibold">Campaign Management</h3>
    </div>
    <div class="p-4 space-y-3">
      <div class="flex items-center justify-between">
        <div class="w-3/5">
          <div class="grid gap-2 md:grid-cols-3">
            <input 
              v-model="search" 
              @input="debouncedFetchCampaigns"
              placeholder="Search campaigns..." 
              class="border rounded px-3 py-2" 
            />
            <select 
              v-model="status" 
              @change="() => fetchCampaigns(1)"
              class="border rounded px-2 py-2"
            >
              <option value="">All Statuses</option>
              <option v-for="statusOption in statuses" :key="statusOption" :value="statusOption">
                {{ statusOption }}
              </option>
            </select>
            <select 
              v-model="category" 
              @change="() => fetchCampaigns(1)"
              class="border rounded px-2 py-2"
            >
              <option value="">All Categories</option>
              <option v-for="categoryOption in categories" :key="categoryOption" :value="categoryOption">
                {{ categoryOption }}
              </option>
            </select>
          </div>
        </div>
        
        <!-- Action Buttons -->
        <div v-if="selectedCampaigns.length > 0" class="flex items-center gap-2">
          <span class="text-sm text-gray-600">{{ selectedCampaigns.length }} selected</span>
          <button 
            @click="bulkAction('active')"
            class="px-4 py-2 bg-green-600 text-white text-sm rounded hover:bg-green-700 transition-colors flex items-center gap-2"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            Activate
          </button>
          <button 
            @click="bulkAction('paused')"
            class="px-4 py-2 bg-yellow-600 text-white text-sm rounded hover:bg-yellow-700 transition-colors flex items-center gap-2"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Pause
          </button>
          <button 
            @click="bulkAction('delete')"
            class="px-4 py-2 bg-red-600 text-white text-sm rounded hover:bg-red-700 transition-colors flex items-center gap-2"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
            </svg>
            Delete
          </button>
        </div>
      </div>
      <table class="w-full text-sm border mt-2">
        <thead class="bg-gray-50">
          <tr>
            <th class="p-2 w-8">
              <input 
                type="checkbox" 
                :checked="isAllSelected"
                @change="toggleSelectAll"
                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
              />
            </th>
            <th class="p-2 text-left w-40">Campaign</th>
            <th class="p-2 text-left w-24">Creator</th>
            <th class="p-2 text-left w-20">Category</th>
            <th class="p-2 text-left w-18">Status</th>
            <th class="p-2 text-left w-16">Goal</th>
            <th class="p-2 text-left w-20">Raised</th>
            <th class="p-2 text-left w-16">Created</th>
            <th class="p-2 text-center w-20">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="loading" class="border-t">
            <td colspan="9" class="p-8 text-center text-gray-500">
              <div class="flex items-center justify-center gap-2">
                <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-blue-600"></div>
                Loading campaigns...
              </div>
            </td>
          </tr>
          <tr v-else-if="filtered.length === 0" class="border-t">
            <td colspan="9" class="p-8 text-center text-gray-500">
              No campaigns found
            </td>
          </tr>
          <tr v-else v-for="c in filtered" :key="c.id" class="border-t hover:bg-gray-50">
            <td class="p-2">
              <input 
                type="checkbox" 
                v-model="selectedCampaigns"
                :value="c.id"
                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
              />
            </td>
            <td class="p-2">
              <div class="flex flex-col">
                <span class="font-medium text-sm truncate" :class="c.deleted_at ? 'line-through text-gray-400' : ''">{{ c.title }}</span>
                <span class="text-xs text-gray-500 truncate max-w-32">{{ c.description }}</span>
              </div>
            </td>
            <td class="p-2">
              <div class="flex items-center gap-1">
                <div class="w-4 h-4 rounded-full bg-gray-200 flex items-center justify-center text-xs font-medium text-gray-600 flex-shrink-0">
                  {{ getInitials(c.creator_name) }}
                </div>
                <span class="text-xs truncate max-w-16">{{ c.creator_name }}</span>
              </div>
            </td>
            <td class="p-2">
              <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">
                {{ c.category }}
              </span>
            </td>
            <td class="p-2">
              <span 
                :class="[
                  'px-2 py-1 text-xs rounded-full',
                  getDisplayStatus(c) === 'deleted' ? 'bg-red-100 text-red-700' :
                  getDisplayStatus(c) === 'active' ? 'bg-green-100 text-green-700' :
                  getDisplayStatus(c) === 'expired' ? 'bg-yellow-100 text-yellow-700' :
                  getDisplayStatus(c) === 'paused' ? 'bg-gray-100 text-gray-700' :
                  'bg-gray-100 text-gray-700'
                ]"
              >
                {{ getDisplayStatus(c).charAt(0).toUpperCase() + getDisplayStatus(c).slice(1) }}
              </span>
            </td>
            <td class="p-2 text-gray-600 text-xs">${{ formatNumber(c.goal_amount) }}</td>
            <td class="p-2">
              <div class="flex flex-col">
                <span class="font-medium text-xs">${{ formatNumber(c.raised_amount) }}</span>
                <div class="w-12 bg-gray-200 rounded-full h-1 mt-1">
                  <div 
                    class="bg-blue-600 h-1 rounded-full" 
                    :style="{ width: Math.min(100, (c.raised_amount / c.goal_amount) * 100) + '%' }"
                  ></div>
                </div>
              </div>
            </td>
            <td class="p-2 text-gray-600 text-xs">{{ formatDate(c.created_at) }}</td>
            <td class="p-1 text-center">
              <button 
                @click="editCampaign(c)"
                class="px-2 py-1 text-blue-600 hover:text-white hover:bg-blue-600 border border-blue-600 rounded text-xs transition-colors flex items-center gap-1"
                title="Edit Campaign"
              >
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit
              </button>
            </td>
          </tr>
        </tbody>
      </table>
      
      <!-- Pagination Controls -->
      <div v-if="pagination.last_page > 1" class="flex items-center justify-between px-4 py-3 border-t">
        <div class="flex items-center text-sm text-gray-700">
          <span>
            Showing {{ ((pagination.current_page - 1) * pagination.per_page) + 1 }} to 
            {{ Math.min(pagination.current_page * pagination.per_page, pagination.total) }} of 
            {{ pagination.total }} campaigns
          </span>
        </div>
        
        <div class="flex items-center space-x-2">
          <!-- Previous Button -->
          <button
            @click="fetchCampaigns(pagination.current_page - 1)"
            :disabled="pagination.current_page <= 1"
            class="px-3 py-1 text-sm border rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            Previous
          </button>
          
          <!-- Page Numbers -->
          <div class="flex items-center space-x-1">
            <!-- First Page -->
            <button
              v-if="pagination.current_page > 3"
              @click="fetchCampaigns(1)"
              class="px-3 py-1 text-sm border rounded hover:bg-gray-50"
            >
              1
            </button>
            <span v-if="pagination.current_page > 4" class="px-2 text-gray-500">...</span>
            
            <!-- Pages around current -->
            <button
              v-for="page in getVisiblePages()"
              :key="page"
              @click="fetchCampaigns(page)"
              :class="[
                'px-3 py-1 text-sm border rounded',
                page === pagination.current_page
                  ? 'bg-blue-600 text-white border-blue-600'
                  : 'hover:bg-gray-50'
              ]"
            >
              {{ page }}
            </button>
            
            <!-- Last Page -->
            <span v-if="pagination.current_page < pagination.last_page - 3" class="px-2 text-gray-500">...</span>
            <button
              v-if="pagination.current_page < pagination.last_page - 2"
              @click="fetchCampaigns(pagination.last_page)"
              class="px-3 py-1 text-sm border rounded hover:bg-gray-50"
            >
              {{ pagination.last_page }}
            </button>
          </div>
          
          <!-- Next Button -->
          <button
            @click="fetchCampaigns(pagination.current_page + 1)"
            :disabled="pagination.current_page >= pagination.last_page"
            class="px-3 py-1 text-sm border rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            Next
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Campaign Management Modal -->
  <CampaignManagementModal 
    :is-open="editModalOpen"
    :campaign="selectedCampaign"
    @close="closeEditModal"
    @updated="handleCampaignUpdated"
  />
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { adminApi } from '@/services/api'
import { useToastStore } from '@/stores/toast'
import CampaignManagementModal from '@/components/ui/CampaignManagementModal.vue'

const toastStore = useToastStore()
const search = ref('')
const status = ref('')
const category = ref('')
const selectedCampaigns = ref<number[]>([])
const campaigns = ref<any[]>([])
const loading = ref(false)
const statuses = ref<string[]>(['active', 'expired', 'paused', 'deleted'])
const categories = ref<string[]>(['Education', 'Healthcare', 'Environment', 'Community', 'Emergency', 'Sports', 'Technology'])
const pagination = ref({
  current_page: 1,
  last_page: 1,
  per_page: 20,
  total: 0
})
const editModalOpen = ref(false)
const selectedCampaign = ref<any>(null)
let searchTimeout: NodeJS.Timeout | null = null

onMounted(async () => {
  await fetchCampaigns()
})

const filtered = computed(() => campaigns.value)

const isAllSelected = computed(() => {
  return filtered.value.length > 0 && filtered.value.every(c => selectedCampaigns.value.includes(c.id))
})

function toggleSelectAll() {
  if (isAllSelected.value) {
    // Deselect all visible campaigns
    selectedCampaigns.value = selectedCampaigns.value.filter(id => !filtered.value.some(c => c.id === id))
  } else {
    // Select all visible campaigns
    const visibleIds = filtered.value.map(c => c.id)
    selectedCampaigns.value = [...new Set([...selectedCampaigns.value, ...visibleIds])]
  }
}

async function fetchCampaigns(page: number = 1) {
  loading.value = true
  try {
    const response = await adminApi.getCampaigns({
      search: search.value || undefined,
      status: status.value || undefined,
      category: category.value || undefined,
      per_page: 20,
      page: page
    })
    
    campaigns.value = response.data
    pagination.value = {
      current_page: response.current_page,
      last_page: response.last_page,
      per_page: response.per_page,
      total: response.total
    }
    
  } catch (error: any) {
    console.error('Failed to fetch campaigns:', error)
    toastStore.error('Failed to load campaigns')
  } finally {
    loading.value = false
  }
}

function debouncedFetchCampaigns() {
  if (searchTimeout) {
    clearTimeout(searchTimeout)
  }
  searchTimeout = setTimeout(() => {
    fetchCampaigns(1) // Reset to page 1 when searching
  }, 300)
}

function getVisiblePages(): number[] {
  const current = pagination.value.current_page
  const last = pagination.value.last_page
  const pages: number[] = []
  
  // Show pages around current page
  const start = Math.max(1, current - 1)
  const end = Math.min(last, current + 1)
  
  for (let i = start; i <= end; i++) {
    pages.push(i)
  }
  
  return pages
}

function getInitials(name: string): string {
  return name
    .split(' ')
    .map(word => word.charAt(0).toUpperCase())
    .join('')
    .substring(0, 2)
}

function formatNumber(num: number): string {
  return new Intl.NumberFormat().format(num)
}

function formatDate(dateString: string): string {
  return new Date(dateString).toLocaleDateString()
}

function getDisplayStatus(campaign: any): string {
  // If campaign is soft deleted, always show as "deleted" regardless of actual status
  if (campaign.deleted_at) {
    return 'deleted'
  }
  return campaign.status
}

function editCampaign(campaign: any) {
  selectedCampaign.value = campaign
  editModalOpen.value = true
}

function closeEditModal() {
  editModalOpen.value = false
  selectedCampaign.value = null
}

function handleCampaignUpdated() {
  // Refresh the campaign list after update
  fetchCampaigns(pagination.value.current_page)
}

async function bulkAction(action: string) {
  if (selectedCampaigns.value.length === 0) return
  
  const selectedCount = selectedCampaigns.value.length
  const selectedTitles = campaigns.value
    .filter(c => selectedCampaigns.value.includes(c.id))
    .map(c => c.title)
    .join(', ')
  
  let confirmMessage = ''
  switch (action) {
    case 'active':
      confirmMessage = `Are you sure you want to activate ${selectedCount} campaign(s)?`
      break
    case 'paused':
      confirmMessage = `Are you sure you want to pause ${selectedCount} campaign(s)?`
      break
    case 'delete':
      confirmMessage = `Are you sure you want to delete ${selectedCount} campaign(s)?`
      break
  }
  
  if (confirm(`${confirmMessage}\n\nCampaigns: ${selectedTitles}`)) {
    try {
      if (action === 'delete') {
        await adminApi.deleteCampaigns(selectedCampaigns.value)
      } else {
        await adminApi.bulkUpdateCampaignStatus(selectedCampaigns.value, action)
      }
      
      // Clear selection
      selectedCampaigns.value = []
      
      // Refresh campaign list
      await fetchCampaigns()
      
      const actionPastTense = action === 'delete' ? 'deleted' : 
                             action === 'active' ? 'activated' :
                             action === 'paused' ? 'paused' : action + 'd'
      
      toastStore.success(`Successfully ${actionPastTense} ${selectedCount} campaign(s)`)
    } catch (error: any) {
      console.error(`Failed to ${action} campaigns:`, error)
      toastStore.error(`Failed to ${action} campaigns. Please try again.`)
    }
  }
}
</script>