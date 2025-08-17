
<template>
  <div class="bg-white border rounded-lg p-4">
    <div class="flex items-center justify-between mb-3">
      <h3 class="font-semibold">Quick Actions</h3>
      <button class="text-sm underline" @click="isExpanded = !isExpanded">{{ isExpanded ? 'Less' : 'More' }}</button>
    </div>
    <div class="grid gap-2" :class="isExpanded ? 'grid-cols-1' : 'grid-cols-1'">
      <Button @click="handleDonateClick" :disabled="!permissions.canDonate" block>Quick Donate</Button>
      <Button variant="secondary" @click="$router.push('/campaign-discovery-search')" block>Browse Campaigns</Button>
      <Button variant="outline" :disabled="!permissions.canCreateCampaigns" @click="handleCreateCampaignClick" block>New Campaign</Button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import Button from '@/components/ui/Button.vue'
import { useUserPermissions, redirectIfSuspended } from '@/utils/userPermissions'

const props = defineProps<{ favoriteCampaigns:any[], userPermissions:any, recentDonations:any[] }>()

const router = useRouter()
const permissions = useUserPermissions()
const isExpanded = ref(false)

const handleDonateClick = () => {
  if (!redirectIfSuspended(router, 'donation')) {
    router.push('/donation-processing-interface')
  }
}

const handleCreateCampaignClick = () => {
  if (!redirectIfSuspended(router, 'campaign')) {
    router.push('/campaign-creation-wizard')
  }
}
</script>
