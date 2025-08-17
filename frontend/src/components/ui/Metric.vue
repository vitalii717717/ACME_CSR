<template>
  <div class="bg-white border rounded-lg p-4">
    <div class="text-xs text-gray-500 mb-1">{{ label }}</div>
    <div class="text-xl font-semibold">{{ value }}</div>
    <div v-if="sub" class="text-xs text-gray-500">{{ sub }}</div>
    <div v-if="trend" class="text-xs" :class="up ? 'text-green-600' : 'text-red-600'">{{ trend }}</div>
  </div>
</template>

<script setup lang="ts">
defineProps<{
  label: string
  value: string | number
  sub?: string
  trend?: string
  up?: boolean
}>()
</script> 