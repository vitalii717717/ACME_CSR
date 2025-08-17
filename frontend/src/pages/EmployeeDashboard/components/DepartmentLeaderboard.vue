
<template>
  <div class="bg-white border rounded-lg p-4 flex flex-col" :style="containerStyle">
    <h3 class="font-semibold mb-4">Leaderboard</h3>
    
    <!-- Toggle Buttons -->
    <div class="flex w-full border rounded-md overflow-hidden mb-4">
      <button 
        @click="activeTab = 'departments'"
        :class="[
          'flex-1 py-2 px-4 text-sm font-medium transition-colors',
          activeTab === 'departments' 
            ? 'bg-blue-600 text-white' 
            : 'bg-white text-gray-700 hover:bg-orange-500 hover:text-white'
        ]"
      >
        Departments
      </button>
      <button 
        @click="activeTab = 'contributors'"
        :class="[
          'flex-1 py-2 px-4 text-sm font-medium border-l transition-colors',
          activeTab === 'contributors' 
            ? 'bg-blue-600 text-white' 
            : 'bg-white text-gray-700 hover:bg-orange-500 hover:text-white'
        ]"
      >
        Top Contributors
      </button>
    </div>

    <!-- Content Container with scrolling -->
    <div class="flex-1 overflow-hidden">
      <!-- Loading State -->
      <div v-if="isLoadingData" class="flex items-center justify-center h-full">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      </div>

      <!-- Departments Tab -->
      <div v-else-if="activeTab === 'departments'" class="h-full overflow-y-auto scrollbar-thin scrollbar-track-gray-100 scrollbar-thumb-gray-300 hover:scrollbar-thumb-gray-400 pr-2 space-y-3">
      <div 
        v-for="(dept, index) in departmentData" 
        :key="dept.name"
        class="border rounded-lg p-3 space-y-2"
      >
        <!-- Department header -->
        <div class="flex items-center gap-2">
          <span class="font-medium">{{ dept.name }}</span>
          <span 
            v-if="dept.isUserDept"
            class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded-full font-medium"
          >
            Your Dept
          </span>
        </div>
        
        <!-- Department stats -->
        <div class="text-sm text-gray-600">
          <span class="font-medium text-gray-900">{{ formatCurrency(dept.total) }}</span>
          • {{ dept.campaigns }} campaigns
          • {{ dept.participants }} participants
        </div>
        
        <!-- Progress bar (relative to #1 department) -->
        <div class="space-y-1">
          <div class="w-full bg-gray-200 rounded-full h-2">
            <div 
              :class="[
                'h-2 rounded-full transition-all duration-500',
                getProgressBarColor(dept.percentage)
              ]"
              :style="{ width: dept.percentage + '%' }"
            ></div>
          </div>
        </div>
      </div>
    </div>

      <!-- Top Contributors Tab -->
      <div v-else class="h-full overflow-y-auto scrollbar-thin scrollbar-track-gray-100 scrollbar-thumb-gray-300 hover:scrollbar-thumb-gray-400 pr-2 space-y-3">
      <!-- Top 10 Contributors -->
      <div 
        v-for="(contributor, index) in contributorData.top10" 
        :key="contributor.name"
        :class="[
          'border rounded-lg p-3 space-y-2',
          contributor.name === authStore.user?.name ? 'border-blue-500 bg-blue-50' : ''
        ]"
      >
        <!-- Contributor header -->
        <div class="flex items-center justify-between">
          <span class="font-medium">{{ contributor.name }}</span>
          <span class="text-sm font-bold text-blue-600">#{{ contributor.rank }}</span>
        </div>
        
        <!-- Contributor stats -->
        <div class="text-sm text-gray-600">
          <span class="font-medium text-gray-900">{{ formatCurrency(contributor.total) }}</span>
          • {{ contributor.campaigns }} campaigns
        </div>
        
        <!-- Progress bar (relative to #1) -->
        <div class="space-y-1">
          <div class="w-full bg-gray-200 rounded-full h-2">
            <div 
              :class="[
                'h-2 rounded-full transition-all duration-500',
                getProgressBarColor(contributor.percentage)
              ]"
              :style="{ width: contributor.percentage + '%' }"
            ></div>
          </div>
        </div>
      </div>

      <!-- Separator if user is not in top 10 -->
      <div v-if="contributorData.showSeparator" class="flex items-center justify-center py-2">
        <div class="text-gray-400 text-lg font-bold">...</div>
      </div>

      <!-- User's ranking if not in top 10 -->
      <div 
        v-if="contributorData.userContributor"
        class="border-2 border-blue-500 bg-blue-50 rounded-lg p-3 space-y-2"
      >
        <!-- Contributor header -->
        <div class="flex items-center justify-between">
          <span class="font-medium text-blue-700">{{ contributorData.userContributor.name }} (You)</span>
          <span class="text-sm font-bold text-blue-600">#{{ contributorData.userContributor.rank }}</span>
        </div>
        
        <!-- Contributor stats -->
        <div class="text-sm text-gray-600">
          <span class="font-medium text-gray-900">{{ formatCurrency(contributorData.userContributor.total) }}</span>
          • {{ contributorData.userContributor.campaigns }} campaigns
        </div>
        
        <!-- Progress bar (relative to #1) -->
        <div class="space-y-1">
          <div class="w-full bg-gray-200 rounded-full h-2">
            <div 
              :class="[
                'h-2 rounded-full transition-all duration-500',
                getProgressBarColor(contributorData.userContributor.percentage)
              ]"
              :style="{ width: contributorData.userContributor.percentage + '%' }"
            ></div>
          </div>
        </div>
      </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { dashboardApi } from '@/services/api'

const props = defineProps<{ 
  loading?: boolean
  targetHeight?: number
}>()

const authStore = useAuthStore()
const activeTab = ref('departments')
const departmentStats = ref<Array<{name:string,total:number,campaigns:number,participants:number}>>([])
const contributorStats = ref<{top10: Array<{name:string,total:number,campaigns:number}>, userRanking: {name:string,total:number,campaigns:number,rank:number} | null}>({ top10: [], userRanking: null })
const isLoadingData = ref(false)

// Computed style for dynamic height
const containerStyle = computed(() => {
  if (props.targetHeight && props.targetHeight > 0) {
    return { height: `${props.targetHeight}px` }
  }
  return {}
})

// Enhanced department data with percentage calculation
const departmentData = computed(() => {
  const departments = departmentStats.value.map(dept => ({
    ...dept,
    isUserDept: dept.name === authStore.currentDepartment // Check if it's user's department
  }))
  
  // Calculate percentage relative to #1 department
  const topAmount = departments[0]?.total || 1
  
  return departments.map(dept => ({
    ...dept,
    percentage: Math.round((dept.total / topAmount) * 100)
  }))
})

// Contributors data with percentage calculation
const contributorData = computed(() => {
  // Calculate percentage relative to #1 contributor
  const topAmount = contributorStats.value.top10[0]?.total || 1
  
  // Add percentage and rank to top 10
  const top10WithPercentage = contributorStats.value.top10.map((contributor, index) => ({
    ...contributor,
    percentage: Math.round((contributor.total / topAmount) * 100),
    rank: index + 1
  }))
  
  // Check if user is in top 10
  const userInTop10 = top10WithPercentage.find(c => c.name === authStore.user?.name)
  
  // Get user ranking with percentage if they're not in top 10
  let userContributor = null
  let showSeparator = false
  
  if (contributorStats.value.userRanking && !userInTop10) {
    userContributor = {
      ...contributorStats.value.userRanking,
      percentage: Math.round((contributorStats.value.userRanking.total / topAmount) * 100)
    }
    showSeparator = true
  }
  
  return {
    top10: top10WithPercentage,
    userContributor,
    showSeparator
  }
})

function formatCurrency(v:number){ 
  if (v==null) return '-'
  if (v>=1_000_000) return `$${(v/1_000_000).toFixed(1)}M`
  if (v>=1_000) return `$${(v/1000).toFixed(1)}K`
  return `$${v.toLocaleString()}`
}

async function fetchLeaderboardData() {
  isLoadingData.value = true
  
  try {
    // Fetch departments and contributors data in parallel
    const [departmentsResponse, contributorsResponse] = await Promise.all([
      dashboardApi.getDepartmentLeaderboard(),
      dashboardApi.getTopContributors()
    ])
    
    departmentStats.value = departmentsResponse
    contributorStats.value = contributorsResponse
  } catch (error) {
    console.error('Failed to fetch leaderboard data:', error)
  } finally {
    isLoadingData.value = false
  }
}

function getProgressBarColor(percentage: number): string {
  if (percentage === 100) return 'bg-orange-500'  // 100%: orange
  if (percentage >= 50) return 'bg-blue-600'      // 50-99%: blue  
  if (percentage >= 30) return 'bg-green-500'     // 30-49%: green
  return 'bg-gray-500'                            // <30%: gray
}

// Fetch data on component mount
onMounted(() => {
  fetchLeaderboardData()
})
</script>
