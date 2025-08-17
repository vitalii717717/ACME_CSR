
<template>
  <div v-if="viewMode==='grid'" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    <CampaignCard v-for="c in campaigns" :key="c.id" :campaign="c" @open-details="$emit('openDetails', $event)" />
  </div>
  <div v-else class="space-y-3">
    <CampaignCard v-for="c in campaigns" :key="c.id" :campaign="c" :compact="true" @open-details="$emit('openDetails', $event)" />
  </div>
</template>

<script setup lang="ts">
import CampaignCard from './CampaignCard.vue'
defineProps<{ campaigns:any[], viewMode:'grid'|'list' }>()
defineEmits<{ openDetails: [campaign: any] }>()
</script>
