
<template>
  <aside class="h-full flex flex-col">
    <div class="p-4 border-b flex items-center justify-between md:block">
      <div class="font-semibold">Menu</div>
      <button class="md:hidden text-sm underline" @click="open = !open">{{ open ? 'Close' : 'Open' }}</button>
    </div>

    <nav class="flex-1 p-3 space-y-5" :class="open ? '' : 'hidden md:block'">
      <section v-for="section in sections" :key="section.title" class="space-y-2">
        <h4 class="px-2 text-xs uppercase tracking-wide text-muted-foreground">{{ section.title }}</h4>
        <div class="space-y-2">
          <RouterLink
            v-for="item in section.items"
            :key="item.path"
            :to="item.path"
            class="group relative flex items-start gap-3 rounded-xl border p-3 hover:bg-muted/50"
            :class="isActive(item.path) ? 'border-foreground' : 'border-border'"
          >
            <AppIcon :name="item.icon" class="w-5 h-5 mt-0.5" />
            <div class="flex-1 min-w-0">
              <div class="flex items-center gap-2">
                <span class="font-medium truncate">{{ item.label }}</span>
                <span v-if="item.badge" class="inline-flex items-center rounded-full border px-1.5 text-[10px] leading-5">
                  {{ item.badge }}
                </span>
              </div>
              <p v-if="item.description" class="text-xs text-muted-foreground mt-0.5">
                {{ item.description }}
              </p>
            </div>
            <span
              v-if="item.badge"
              class="absolute -top-1 -right-1 inline-flex items-center justify-center w-5 h-5 text-[10px] font-bold text-white bg-accent rounded-full md:hidden"
            >
              {{ item.badge }}
            </span>
          </RouterLink>
        </div>
      </section>
    </nav>
  </aside>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { campaignApi } from '@/services/api'
import AppIcon from '@/components/AppIcon.vue'

const route = useRoute()
const authStore = useAuthStore()
const open = ref(false)

const notifications = ref({
  campaigns: 0,
  activeCampaigns: 0,
  admin: 2,
})

const sections = computed(() => {
  const baseSections = [
    {
      title: 'Overview',
      items: [
        { path: '/employee-dashboard', label: 'Dashboard', icon: 'LayoutDashboard', description: 'Personal activity hub' }
      ]
    },
    {
      title: 'Campaigns',
      items: authStore.isSuperManager 
        ? [
            { path: '/campaign-discovery-search', label: 'Discover', icon: 'Search', description: 'Find active campaigns' },
            { path: '/campaign-creation-wizard', label: 'Create', icon: 'PlusCircle', description: 'Start a new campaign' }
          ]
        : [
            { path: '/campaign-discovery-search', label: 'Discover', icon: 'Search', description: 'Find active campaigns' },
            { path: '/campaign-creation-wizard', label: 'Create', icon: 'PlusCircle', description: 'Start a new campaign' },
            { path: '/campaign-management-dashboard', label: 'Manage', icon: 'FolderKanban', description: 'Overview & settings', badge: notifications.value.campaigns }
          ]
    },
    {
              title: 'Donations',
        items: [
          { path: '/donation-processing-interface', label: 'Make Donation', icon: 'Heart', description: 'Support campaigns', badge: notifications.value.activeCampaigns }
        ]
    }
  ]

  // Only show Administration section for SuperManager users
  if (authStore.isSuperManager) {
    baseSections.push({
      title: 'Administration',
      items: [
        { path: '/administrative-control-panel', label: 'Control Panel', icon: 'ShieldCheck', description: 'System oversight', badge: notifications.value.admin }
      ]
    })
  }

  return baseSections
})

async function fetchCampaignCount() {
  try {
    const response = await campaignApi.getAll({ per_page: 1 }) // Just get count, not all data
    notifications.value.campaigns = response.meta?.total || 0
  } catch (error) {
    console.error('Failed to fetch campaign count:', error)
    // Keep default value of 0 on error
  }
}

async function fetchActiveCampaignsCount() {
  try {
    // Get all campaigns to get accurate count
    const response = await campaignApi.discover({ per_page: 9999 })
    console.log('Total campaigns from discover:', response.data.length)
    
    // Filter for truly active campaigns (not expired)
    const activeCampaigns = response.data.filter((campaign: any) => {
      if (!campaign.deadline) {
        return true // No deadline means active
      }
      const isActive = new Date() <= new Date(campaign.deadline)
      return isActive // Not expired
    })
    
    console.log('Active campaigns count (not expired):', activeCampaigns.length)
    notifications.value.activeCampaigns = activeCampaigns.length
  } catch (error) {
    console.error('Failed to fetch active campaigns count:', error)
    // Keep default value of 0 on error
  }
}



function isActive(path: string) {
  return route.path === path || route.path.startsWith(path + '/')
}

onMounted(() => {
  fetchCampaignCount()
  fetchActiveCampaignsCount()
})


</script>
