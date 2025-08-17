
<template>
  <section class="space-y-4">
    <h1 class="text-2xl font-bold">Campaign Discovery & Search</h1>

    <SearchHeader
      :search-query="searchQuery"
      :view-mode="viewMode"
      @update:search-query="v => searchQuery = v"
      @update:view-mode="v => viewMode = v"
    />



    <div v-if="loading" class="flex items-center justify-center py-12">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      <span class="ml-2 text-gray-600">Loading campaigns...</span>
    </div>

    <div v-else-if="allCampaigns.length === 0" class="text-center py-12">
      <div class="text-gray-500">
        <p class="text-lg mb-2">No campaigns found</p>
        <p class="text-sm">There are currently no active campaigns available.</p>
      </div>
    </div>

    <div v-else class="grid gap-6 md:grid-cols-[260px_1fr]">
      <FilterSidebar :filters="filters" @update="v => filters = v" />
      <CampaignGrid :campaigns="filteredCampaigns" :view-mode="viewMode" @open-details="openCampaignDetails" />
    </div>

    <!-- Campaign Detail Modal -->
    <CampaignManagementModal 
      :is-open="modalOpen" 
      :campaign="selectedCampaign" 
      :loading="modalLoading"
      :show-management-tools="canManageCampaign"
      @close="closeCampaignDetails" 
    />
  </section>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useToastStore } from '@/stores/toast'
import { useAuthStore } from '@/stores/auth'
import { campaignApi } from '@/services/api'
import SearchHeader from './CampaignDiscoverySearch/components/SearchHeader.vue'
import FilterSidebar from './CampaignDiscoverySearch/components/FilterSidebar.vue'
import CampaignGrid from './CampaignDiscoverySearch/components/CampaignGrid.vue'
import CampaignManagementModal from '@/components/ui/CampaignManagementModal.vue'

const toastStore = useToastStore()
const authStore = useAuthStore()
const searchQuery = ref('')
const viewMode = ref<'grid'|'list'>('grid')
const filters = ref({ category: null as null | string, department: null as null | string, quickFilter: 'none' as string })
const allCampaigns = ref<any[]>([])
const loading = ref(false)

// Modal state
const modalOpen = ref(false)
const modalLoading = ref(false)
const selectedCampaign = ref<any>(null)

const filteredCampaigns = computed(() => {
  let list = allCampaigns.value.filter(c => 
    (!searchQuery.value || c.title.toLowerCase().includes(searchQuery.value.toLowerCase())) &&
    (!filters.value.category || c.category === filters.value.category) &&
    (!filters.value.department || c.department === filters.value.department)
  )

  // Apply quick filter sorting
  switch (filters.value.quickFilter) {
    case 'ending-soon':
      list.sort((a, b) => (a.daysLeft || 999) - (b.daysLeft || 999))
      break
    case 'highly-raised':
      list.sort((a, b) => b.raised - a.raised)
      break
    case 'recently-created':
      list.sort((a, b) => new Date(b.createdAt).getTime() - new Date(a.createdAt).getTime())
      break
    case 'high-goal':
      list.sort((a, b) => b.goal - a.goal)
      break
    case 'most-contributors':
      // Assuming we have a contributor count field - using a simple calculation for now
      list.sort((a, b) => (Math.floor(b.raised / 100) + 10) - (Math.floor(a.raised / 100) + 10))
      break
    default:
      // 'none' or 'all' - no sorting, keep original order
      break
  }

  return list
})

// Check if current user can manage the selected campaign
const canManageCampaign = computed(() => {
  if (!selectedCampaign.value || !authStore.user) return false
  
  // SuperManager (admin) can manage all campaigns
  if (authStore.isSuperManager) return true
  
  // Regular users can only manage their own campaigns
  return selectedCampaign.value.ownerId === authStore.user.id
})

async function fetchCampaigns() {
  loading.value = true
  try {
    const response = await campaignApi.discover({ per_page: 9999 })
    allCampaigns.value = response.data.map((campaign: any) => ({
      id: campaign.id,
      title: campaign.title,
      summary: campaign.summary,
      description: campaign.description,
      category: campaign.category,
      department: campaign.department,
      image: campaign.image || 'https://images.unsplash.com/photo-1497486751825-1233686d5d80?w=800&h=400&fit=crop', // Default image if none
      raised: campaign.raised,
      goal: campaign.goal,
      match: campaign.match || 0,
      daysLeft: campaign.daysLeft,
      status: campaign.status,
      createdAt: campaign.createdAt,
      deadline: campaign.deadline,
      ownerId: campaign.ownerId,
      ownerName: campaign.ownerName
    }))
  } catch (error: any) {
    console.error('Failed to fetch campaigns:', error)
    toastStore.error('Failed to load campaigns')
  } finally {
    loading.value = false
  }
}



async function openCampaignDetails(campaign: any) {
  selectedCampaign.value = campaign
  modalOpen.value = true
  
  // Optionally fetch more detailed campaign data here
  // For now, we'll use the data we already have
}

function closeCampaignDetails() {
  modalOpen.value = false
  selectedCampaign.value = null
}

onMounted(() => {
  fetchCampaigns()
})
</script>
