
<template>
  <div class="bg-white border rounded-lg">
    <div class="p-3 border-b">
      <h3 class="font-medium text-sm">Campaign Oversight</h3>
    </div>
    <div class="p-2 space-y-2">
      <div v-if="loading" class="p-4 text-center text-gray-500 text-xs">
        <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600 mx-auto mb-2"></div>
        Loading...
      </div>
      <template v-else>
        <div class="border rounded p-2">
          <div class="text-xs text-gray-500">Active</div>
          <div class="text-lg font-semibold">{{ active }}</div>
        </div>
        <div class="border rounded p-2">
          <div class="text-xs text-gray-500">Paused</div>
          <div class="text-lg font-semibold">{{ paused }}</div>
        </div>
        <div class="border rounded p-2">
          <div class="text-xs text-gray-500">Expired</div>
          <div class="text-lg font-semibold">{{ expired }}</div>
        </div>
        <div class="border rounded p-2">
          <div class="text-xs text-gray-500">Deleted</div>
          <div class="text-lg font-semibold">{{ deleted }}</div>
        </div>
      </template>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { adminApi } from '@/services/api'

const active = ref(0)
const paused = ref(0)
const expired = ref(0)
const deleted = ref(0)
const loading = ref(false)

onMounted(async () => {
  await fetchOverview()
})

async function fetchOverview() {
  loading.value = true
  try {
    const response = await adminApi.getCampaignOverview()
    active.value = response.active
    paused.value = response.paused
    expired.value = response.expired
    deleted.value = response.deleted
  } catch (error: any) {
    console.error('Failed to fetch campaign overview:', error)
  } finally {
    loading.value = false
  }
}
</script>
