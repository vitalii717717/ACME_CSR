
<template>
  <div class="bg-white border rounded-lg">
    <div class="p-4 border-b"><h3 class="font-semibold">Audit Trail</h3></div>
    <div class="p-4">
      <ul class="space-y-2 text-sm">
        <li v-for="e in events" :key="e.id" class="flex items-center justify-between border-b pb-2">
          <span>{{ e.text }}</span>
          <span class="text-xs text-gray-500">{{ e.time }}</span>
        </li>
      </ul>
    </div>
  </div>
</template>

<script setup lang="ts">
const events = [
  { id:1, text:'User role changed: Michael Chen → Manager', time:'2h ago' },
  { id:2, text:'Campaign paused: Urban Greening', time:'1d ago' },
  { id:3, text:'System settings updated by Admin', time:'3d ago' }
]
</script>
