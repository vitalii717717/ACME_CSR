
<template>
  <div class="bg-white border rounded-lg p-4">
    <h3 class="font-semibold mb-3">Management Tools</h3>
    <div class="flex flex-wrap gap-2">
      <button class="px-3 py-2 border rounded" @click="pause">{{ campaign?.status==='paused' ? 'Resume' : 'Pause' }}</button>
      <button class="px-3 py-2 border rounded" @click="edit">Edit Details</button>
      <button class="px-3 py-2 border rounded" @click="share">Share</button>
      <RouterLink class="px-3 py-2 border rounded" to="/donation-processing-interface">Open Donations</RouterLink>
    </div>
  </div>
</template>

<script setup lang="ts">
const props = defineProps<{ campaign:any }>()

function pause(){ alert('Toggled status (demo)') }
function edit(){ alert('Open edit dialog (demo)') }
function share(){ alert('Share link copied (demo)') }
</script>
