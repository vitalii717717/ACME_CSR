
<template>
  <div class="flex items-center gap-2">
    <button class="px-3 py-2 border rounded" :disabled="!canPrev || loading" @click="$emit('prev')">Back</button>
    <button class="px-3 py-2 border rounded" v-if="canNext" :disabled="loading" @click="$emit('next')">Next</button>
    <button 
      class="px-3 py-2 rounded bg-black text-white disabled:opacity-50 disabled:cursor-not-allowed" 
      v-else 
      :disabled="!canSubmit || loading" 
      @click="$emit('submit')"
    >
      <span v-if="loading" class="flex items-center gap-2">
        <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        Creating...
      </span>
      <span v-else>Submit</span>
    </button>
  </div>
</template>

<script setup lang="ts">
defineProps<{ 
  canPrev: boolean
  canNext: boolean
  canSubmit: boolean
  loading?: boolean
}>()
</script>
