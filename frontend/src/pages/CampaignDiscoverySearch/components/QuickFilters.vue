
<template>
  <div class="flex flex-wrap gap-2">
    <button class="px-3 py-1.5 text-sm border rounded-full" @click="$emit('apply','ending-soon')">Ending soon</button>
    <button class="px-3 py-1.5 text-sm border rounded-full" @click="$emit('apply','high-match')">High match</button>
    <button class="px-3 py-1.5 text-sm border rounded-full" @click="$emit('apply','education')">Education</button>
    <button class="px-3 py-1.5 text-sm border rounded-full" @click="$emit('apply','reset')">Reset</button>
  </div>
</template>

<script setup lang="ts">
defineProps<{ activeFilters:any }>()
</script>
