
<template>
  <div class="text-xs text-gray-500">Auto-save: <span :class="{
    'text-gray-500': status==='idle',
    'text-yellow-600': status==='saving',
    'text-green-600': status==='saved'
  }">{{ status }}</span></div>
</template>
<script setup lang="ts">
defineProps<{ status:'idle'|'saving'|'saved' }>()
</script>
