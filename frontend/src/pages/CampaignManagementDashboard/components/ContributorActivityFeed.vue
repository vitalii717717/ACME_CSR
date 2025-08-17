
<template>
  <div class="bg-white border rounded-lg p-4">
    <h3 class="font-semibold mb-3">Contributor Activity</h3>
    <ul class="space-y-2">
      <li v-for="a in activities" :key="a.id" class="text-sm flex items-center justify-between">
        <span>{{ a.text || (a.who + ' ' + a.text) }}</span>
        <span class="text-xs text-gray-500">{{ a.time }}</span>
      </li>
    </ul>
  </div>
</template>

<script setup lang="ts">
defineProps<{ activities:any[] }>()
</script>
