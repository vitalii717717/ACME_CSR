
<template>
  <section class="space-y-6">
    <h1 class="text-2xl font-bold">Employee Dashboard</h1>

    <!-- Full width recent campaign showcase -->
    <div v-if="loading.campaign" class="bg-white border rounded-lg overflow-hidden">
      <div class="h-80 bg-gray-200 animate-pulse flex items-center justify-center">
        <div class="text-gray-500">Loading latest campaign...</div>
      </div>
    </div>
    <FeaturedCampaignHero v-else-if="mostRecentCampaign" :featured-campaign="mostRecentCampaign" />
    <div v-else class="bg-white border rounded-lg overflow-hidden">
      <div class="h-80 bg-gray-100 flex items-center justify-center">
        <div class="text-gray-500">No campaigns available</div>
      </div>
    </div>

    <div class="space-y-6">
      <!-- Personal Impact + Recommended Campaigns | Leaderboard -->
      <div class="grid gap-6 md:grid-cols-2">
        <!-- Left Column: Personal Impact + Recommended Campaigns (stacked) -->
        <div ref="leftColumnRef" class="space-y-6">
          <PersonalDonationSummary :donation-data="donationData" :loading="loading.donations" />
          <RecommendedCampaigns />
        </div>
        
        <!-- Right Column: Leaderboard (matches left column height) -->
        <DepartmentLeaderboard :target-height="leftColumnHeight" />
      </div>

      <!-- Recent Activity Feed - Full Width -->
      <RecentActivityFeed 
        :activities="activities" 
        :loading="loading.activities" 
        @scope-changed="handleActivityScopeChange"
      />
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref, onMounted, nextTick, onUpdated } from 'vue'
import { dashboardApi, campaignApi } from '@/services/api'
import FeaturedCampaignHero from './EmployeeDashboard/components/FeaturedCampaignHero.vue'
import PersonalDonationSummary from './EmployeeDashboard/components/PersonalDonationSummary.vue'
import DepartmentLeaderboard from './EmployeeDashboard/components/DepartmentLeaderboard.vue'
import RecentActivityFeed from './EmployeeDashboard/components/RecentActivityFeed.vue'
import RecommendedCampaigns from './EmployeeDashboard/components/RecommendedCampaigns.vue'

// Most recent campaign to be populated from API
const mostRecentCampaign = ref(null)

const donationData = ref({
  ytdContributions: 0,
  ytdGrowth: 0,
  avgDonation: 0,
  monthlyDonations: [0,0,0,0,0,0,0,0,0,0,0,0],
  recurringDonations: 0,
  oneTimeDonations: 0,
  pendingDonations: 0
})

const activities = ref<Array<{id: string, type: string, title: string, time: string}>>([])
const currentActivityScope = ref<'all' | 'me'>('all')

// Loading states
const loading = ref({
  donations: false,
  activities: false,
  campaign: false
})

// Height tracking for left column
const leftColumnRef = ref<HTMLElement | null>(null)
const leftColumnHeight = ref(0)

// Function to measure left column height
const measureLeftColumnHeight = async () => {
  await nextTick()
  if (leftColumnRef.value) {
    leftColumnHeight.value = leftColumnRef.value.offsetHeight
  }
}

// Fetch recent activity with current scope
const fetchRecentActivity = async () => {
  try {
    loading.value.activities = true
    activities.value = await dashboardApi.getRecentActivity(10, currentActivityScope.value)
  } catch (error) {
    console.error('Error fetching recent activity:', error)
  } finally {
    loading.value.activities = false
  }
}

// Handle activity scope change from child component
const handleActivityScopeChange = (scope: 'all' | 'me') => {
  currentActivityScope.value = scope
  fetchRecentActivity()
}

// Fetch data from backend
const fetchDashboardData = async () => {
  try {
    // Fetch most recent campaign
    loading.value.campaign = true
    const campaignsResponse = await campaignApi.discover({ sort: 'recent', per_page: 1 })
    if (campaignsResponse.data.length > 0) {
      const latestCampaign = campaignsResponse.data[0]
      mostRecentCampaign.value = {
        id: latestCampaign.id,
        title: latestCampaign.title,
        description: latestCampaign.summary || latestCampaign.description || '',
        image: latestCampaign.image || 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?w=1200&h=600&fit=crop',
        goal: latestCampaign.goal,
        raised: latestCampaign.raised,
        matchPercentage: latestCampaign.match || 0,
        daysLeft: latestCampaign.daysLeft || 0,
        totalDonors: Math.floor(latestCampaign.raised / 100) + 10 // Mock donor count
      }
    }
  } catch (error) {
    console.error('Error fetching recent campaign:', error)
  } finally {
    loading.value.campaign = false
  }

  try {
    // Fetch donation summary
    loading.value.donations = true
    donationData.value = await dashboardApi.getDonationSummary()
  } catch (error) {
    console.error('Error fetching donation summary:', error)
  } finally {
    loading.value.donations = false
  }

  // Measure left column height after donation data loads
  await measureLeftColumnHeight()

  await fetchRecentActivity()
}

// Load data on component mount
onMounted(() => {
  fetchDashboardData()
})

// Measure height after data loads and on updates
onUpdated(() => {
  measureLeftColumnHeight()
})
</script>

<style scoped>
.equal-height-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 1.5rem;
}

@media (min-width: 768px) {
  .equal-height-grid {
    grid-template-columns: 1fr 1fr;
    align-items: stretch;
  }
}
</style>
