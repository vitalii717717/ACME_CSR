
<template>
  <section class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Campaign Management Dashboard</h1>
      <button 
        @click="refreshAllCampaigns" 
        :disabled="loading || expiredLoading"
        class="px-4 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
      >
        {{ (loading || expiredLoading) ? 'Refreshing...' : 'Refresh' }}
      </button>
    </div>

    <div v-if="loading" class="flex items-center justify-center py-12">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      <span class="ml-2 text-gray-600">Loading campaigns...</span>
    </div>

    <div v-else-if="campaigns.length === 0 && expiredCampaigns.length === 0" class="text-center py-12">
      <div class="text-gray-500">
        <p class="text-lg mb-2">No campaigns found</p>
        <p class="text-sm">Create your first campaign to get started!</p>
      </div>
    </div>

    <div v-else class="grid gap-6 lg:grid-cols-[280px_1fr]">
      <!-- Enhanced Sidebar with Both Active and Expired Campaigns -->
      <div class="space-y-6">
        <!-- Active Campaigns Section -->
        <div v-if="campaigns.length > 0">
          <CampaignNavigationSidebar
            :campaigns="campaigns"
            :selected-campaign="selectedId"
            @select="id => selectedId = id"
            @open-modal="openModal"
          />
        </div>

        <!-- Expired Campaigns Section -->
        <div v-if="expiredCampaigns.length > 0" class="border-t pt-6">
          <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-900">Expired Campaigns</h3>
            <div v-if="expiredLoading" class="animate-spin rounded-full h-4 w-4 border-b-2 border-gray-400"></div>
          </div>
          
          <div class="space-y-2">
            <div
              v-for="campaign in expiredCampaigns"
              :key="campaign.id"
              @click="selectedId = campaign.id"
              :class="[
                'p-3 rounded-lg cursor-pointer transition-colors border',
                selectedId === campaign.id 
                  ? 'bg-gray-100 border-gray-300' 
                  : 'hover:bg-gray-50 border-gray-200'
              ]"
            >
              <div class="flex items-start justify-between">
                <div class="flex-1 min-w-0">
                  <h4 class="text-sm font-medium text-gray-900 truncate">{{ campaign.title }}</h4>
                  <p class="text-xs text-gray-500 mt-1">{{ campaign.category }}</p>
                  <div class="flex items-center gap-2 mt-2">
                    <span 
                      :class="[
                        'px-2 py-1 text-xs rounded-full',
                        campaign.deletedAt 
                          ? 'bg-red-100 text-red-700' 
                          : 'bg-gray-100 text-gray-700'
                      ]"
                    >
                      {{ campaign.deletedAt ? 'Deleted' : campaign.status }}
                    </span>
                  </div>
                </div>
                <button
                  @click.stop="openModal(campaign)"
                  class="ml-2 p-1 text-gray-400 hover:text-gray-600 transition-colors"
                  title="View Details"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Empty State for Expired Campaigns -->
        <div v-else-if="!expiredLoading && campaigns.length > 0" class="border-t pt-6">
          <h3 class="font-semibold text-gray-900 mb-4">Expired Campaigns</h3>
          <div class="text-center py-8">
            <div class="text-gray-400">
              <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
              </svg>
              <p class="text-sm text-gray-500">No expired campaigns</p>
            </div>
          </div>
        </div>
      </div>

      <div class="space-y-6">
        <div v-if="!current" class="bg-white border rounded-lg p-8 text-center">
          <div class="text-gray-500">
            <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
            </svg>
            <h3 class="text-lg font-medium mb-2">Select a Campaign</h3>
            <p class="text-sm">Choose a campaign from the sidebar to view its details and analytics</p>
          </div>
        </div>
        
        <template v-else>
          <MetricsPanel :campaign="current" />
          <AnalyticsCharts :campaign="current" />
          <ContributorActivityFeed :activities="activities" />
        </template>
      </div>
    </div>

    <!-- Campaign Management Modal -->
    <CampaignManagementModal
      :is-open="modalOpen"
      :campaign="selectedCampaign"
      :loading="modalLoading"
      :show-management-tools="canManageCampaign"
      @close="closeModal"
      @campaign-updated="handleCampaignUpdated"
    />
  </section>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue'
import { useToastStore } from '@/stores/toast'
import { useAuthStore } from '@/stores/auth'
import { campaignApi } from '@/services/api'
import CampaignNavigationSidebar from './CampaignManagementDashboard/components/CampaignNavigationSidebar.vue'
import MetricsPanel from './CampaignManagementDashboard/components/MetricsPanel.vue'
import AnalyticsCharts from './CampaignManagementDashboard/components/AnalyticsCharts.vue'
import ContributorActivityFeed from './CampaignManagementDashboard/components/ContributorActivityFeed.vue'
import CampaignManagementModal from '@/components/ui/CampaignManagementModal.vue'

const toastStore = useToastStore()
const authStore = useAuthStore()
const campaigns = ref<any[]>([])
const expiredCampaigns = ref<any[]>([])
const selectedId = ref('')
const loading = ref(false)
const expiredLoading = ref(false)
const modalOpen = ref(false)
const selectedCampaign = ref<any>(null)
const modalLoading = ref(false)

const current = computed(() => {
  return campaigns.value.find(c => c.id === selectedId.value) || 
         expiredCampaigns.value.find(c => c.id === selectedId.value)
})
const activities = ref<Array<{
  id: number
  type: string
  who?: string
  text: string
  time: string
}>>([])

// Watch for campaign selection changes to load activities
watch(selectedId, async (newId) => {
  if (newId) {
    await loadCampaignActivities(newId)
  }
}, { immediate: true })

// Check if current user can manage the selected campaign
// In the management dashboard, users can only see their own campaigns (backend filtered)
// So if a campaign appears here, the user should always be able to manage it
const canManageCampaign = computed(() => {
  // Always return true for campaigns in management dashboard since they're pre-filtered by backend
  return !!selectedCampaign.value
})

async function fetchCampaigns() {
  loading.value = true
  try {
    // Fetch only active campaigns (default behavior)
    const response = await campaignApi.getAll()
    campaigns.value = await processCampaignsWithContributors(response.data)
  } catch (error: any) {
    console.error('Failed to fetch campaigns:', error)
    toastStore.error('Failed to load campaigns')
  } finally {
    loading.value = false
  }
}

async function fetchExpiredCampaigns() {
  expiredLoading.value = true
  try {
    // Fetch deleted/expired campaigns
    const response = await campaignApi.getAll({ include_deleted: true })
    // Filter to only show deleted or expired campaigns
    const expiredOnly = response.data.filter(campaign => 
      campaign.deletedAt || campaign.status === 'expired' || campaign.status === 'deleted'
    )
    expiredCampaigns.value = await processCampaignsWithContributors(expiredOnly)
  } catch (error: any) {
    console.error('Failed to fetch expired campaigns:', error)
    toastStore.error('Failed to load expired campaigns')
  } finally {
    expiredLoading.value = false
  }
}

async function processCampaignsWithContributors(campaignList: any[]) {
  return await Promise.all(
    campaignList.map(async (campaign: any) => {
      try {
        // Get donations for this campaign to calculate real contributor count
        const donationsResponse = await campaignApi.getCampaignDonations(campaign.id)
        const uniqueContributors = new Set(
          donationsResponse.data
            .filter(donation => donation.user)
            .map(donation => donation.user!.id)
        ).size
        
        return {
          id: campaign.id,
          title: campaign.title,
          summary: campaign.summary,
          description: campaign.description,
          goal: campaign.goal,
          raised: campaign.raised,
          contributors: uniqueContributors,
          status: campaign.deletedAt ? 'deleted' : campaign.status,
          category: campaign.category,
          department: campaign.department,
          image: campaign.image,
          createdAt: campaign.createdAt,
          deadline: campaign.deadline,
          ownerId: campaign.ownerId,
          ownerName: campaign.ownerName,
          deletedAt: campaign.deletedAt
        }
      } catch (error) {
        // If we can't get donations, fall back to 0 contributors
        console.warn(`Failed to get donations for campaign ${campaign.id}:`, error)
        return {
          id: campaign.id,
          title: campaign.title,
          summary: campaign.summary,
          description: campaign.description,
          goal: campaign.goal,
          raised: campaign.raised,
          contributors: 0,
          status: campaign.deletedAt ? 'deleted' : campaign.status,
          category: campaign.category,
          department: campaign.department,
          image: campaign.image,
          createdAt: campaign.createdAt,
          deadline: campaign.deadline,
          ownerId: campaign.ownerId,
          ownerName: campaign.ownerName,
          deletedAt: campaign.deletedAt
        }
      }
    })
  )
}

async function loadCampaignActivities(campaignId: number) {
  try {
    const donationsResponse = await campaignApi.getCampaignDonations(campaignId)
    
    // Convert donations to activity feed format
    const donationActivities = donationsResponse.data
      .slice(0, 10) // Show last 10 donations
      .map(donation => ({
        id: parseInt(donation.id),
        type: 'donation',
        who: donation.is_anonymous ? 'Anonymous' : donation.user?.name || 'Unknown',
        text: `donated $${donation.amount.toLocaleString()}`,
        time: formatTimeAgo(donation.created_at)
      }))
    
    activities.value = donationActivities
  } catch (error) {
    console.error('Failed to load campaign activities:', error)
    activities.value = []
  }
}

function formatTimeAgo(dateString: string): string {
  const date = new Date(dateString)
  const now = new Date()
  const diffInMinutes = Math.floor((now.getTime() - date.getTime()) / (1000 * 60))
  
  if (diffInMinutes < 1) return 'Just now'
  if (diffInMinutes < 60) return `${diffInMinutes}m ago`
  
  const diffInHours = Math.floor(diffInMinutes / 60)
  if (diffInHours < 24) return `${diffInHours}h ago`
  
  const diffInDays = Math.floor(diffInHours / 24)
  if (diffInDays < 7) return `${diffInDays}d ago`
  
  const diffInWeeks = Math.floor(diffInDays / 7)
  return `${diffInWeeks}w ago`
}

async function openModal(campaign: any) {
  modalOpen.value = true
  selectedCampaign.value = campaign
  modalLoading.value = true
  
  // Fetch detailed campaign data
  try {
    const response = await campaignApi.getById(campaign.id)
    selectedCampaign.value = response.data
  } catch (error: any) {
    console.error('Failed to fetch campaign details:', error)
    toastStore.error('Failed to load campaign details')
  } finally {
    modalLoading.value = false
  }
}

function closeModal() {
  modalOpen.value = false
  selectedCampaign.value = null
}

function handleCampaignUpdated(updatedCampaign: { id: string; status: string }) {
  // Update the campaign in the campaigns list
  const campaignIndex = campaigns.value.findIndex(c => c.id === updatedCampaign.id)
  if (campaignIndex !== -1) {
    campaigns.value[campaignIndex].status = updatedCampaign.status
  }
  
  // Update the selectedCampaign if it's the same one
  if (selectedCampaign.value && selectedCampaign.value.id === updatedCampaign.id) {
    selectedCampaign.value.status = updatedCampaign.status
  }
}

async function refreshAllCampaigns() {
  await Promise.all([
    fetchCampaigns(),
    fetchExpiredCampaigns()
  ])
}

onMounted(() => {
  refreshAllCampaigns()
})
</script>
